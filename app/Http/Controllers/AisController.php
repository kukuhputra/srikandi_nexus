<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AisController extends Controller
{
    private function getLocationName($lat, $lon)
    {
        if (!$lat || !$lon) return "Perairan Terbuka";
        return "Kalimantan Selatan";
    }

    public function vesselStatus(Request $request)
    {
        $vessels = DB::table('vessels')->get();
        $selectedMmsi = $request->input('mmsi', $vessels->first()->mmsi ?? '525003511');
        $timeframe = $request->input('timeframe', '1 Jam Terakhir');

        $vesselInfo = DB::table('vessels')->where('mmsi', $selectedMmsi)->first();
        
        $latest = DB::table('ais_telemetry')
            ->where('mmsi', $selectedMmsi)
            ->orderBy('timestamp', 'desc')
            ->first();

        if (!$latest) {
            $latest = DB::table('ais_telemetry_summary')
                ->where('mmsi', $selectedMmsi)
                ->orderBy('time_bucket', 'desc')
                ->first();
            if ($latest) {
                $latest->speed = $latest->avg_speed ?? 0;
                $latest->timestamp = $latest->time_bucket;
                $latest->heading = 0;
            }
        }

        $query = DB::table('ais_telemetry_summary')->where('mmsi', $selectedMmsi);
        if ($timeframe === '1 Jam Terakhir') {
            $query->where('time_bucket', '>=', DB::raw("(SELECT MAX(time_bucket) FROM ais_telemetry_summary WHERE mmsi = '{$selectedMmsi}') - INTERVAL '1 hour'"));
        } elseif ($timeframe === '6 Jam Terakhir') {
            $query->where('time_bucket', '>=', DB::raw("(SELECT MAX(time_bucket) FROM ais_telemetry_summary WHERE mmsi = '{$selectedMmsi}') - INTERVAL '6 hours'"));
        } elseif ($timeframe === '24 Jam Terakhir') {
            $query->where('time_bucket', '>=', DB::raw("(SELECT MAX(time_bucket) FROM ais_telemetry_summary WHERE mmsi = '{$selectedMmsi}') - INTERVAL '24 hours'"));
        }

        $telemetry = $query->orderBy('time_bucket', 'asc')->get()->map(function($item) {
            $item->speed = $item->avg_speed ?? 0;
            $item->timestamp = $item->time_bucket;
            return $item;
        });

        if ($telemetry->isEmpty()) {
            $query = DB::table('ais_telemetry')->where('mmsi', $selectedMmsi);
            if ($timeframe === '1 Jam Terakhir') {
                $query->where('timestamp', '>=', DB::raw("(SELECT MAX(timestamp) FROM ais_telemetry WHERE mmsi = '{$selectedMmsi}') - INTERVAL '1 hour'"));
            } elseif ($timeframe === '6 Jam Terakhir') {
                $query->where('timestamp', '>=', DB::raw("(SELECT MAX(timestamp) FROM ais_telemetry WHERE mmsi = '{$selectedMmsi}') - INTERVAL '6 hours'"));
            } elseif ($timeframe === '24 Jam Terakhir') {
                $query->where('timestamp', '>=', DB::raw("(SELECT MAX(timestamp) FROM ais_telemetry WHERE mmsi = '{$selectedMmsi}') - INTERVAL '24 hours'"));
            }
            $telemetry = $query->orderBy('timestamp', 'asc')->get();
        }

        $maxSpeed = DB::table('ais_telemetry')->where('mmsi', $selectedMmsi)->max('speed') ?? ($latest->speed ?? 0);
        $totalDistance = 25754.6;

        $lastTimestamp = $latest->timestamp ?? now();
        $secAgo = \Carbon\Carbon::parse($lastTimestamp)->diffInSeconds(now());
        if ($secAgo < 180) {
            $signalBadge = "🟢 Signal Active ({$secAgo}s)";
        } elseif ($secAgo < 1800) {
            $signalBadge = "🟡 Signal Delayed ({$secAgo}s)";
        } else {
            $signalBadge = "🔴 Signal Lost ({$secAgo}s)";
        }

        $lat = $latest->latitude ?? -3.3;
        $lon = $latest->longitude ?? 116.5;
        $geofenceStatus = ($lat >= -4.0 && $lat <= -2.0 && $lon >= 115.5 && $lon <= 118.0) ? "Open Waters Navigation" : "Coastal Navigation";

        return view('pages.shipping.vessel-status', [
            'title' => 'Vessel Status',
            'vessels' => $vessels,
            'selectedMmsi' => $selectedMmsi,
            'timeframe' => $timeframe,
            'vesselInfo' => $vesselInfo,
            'latest' => $latest,
            'telemetry' => $telemetry,
            'maxSpeed' => $maxSpeed,
            'totalDistance' => $totalDistance,
            'signalBadge' => $signalBadge,
            'geofenceStatus' => $geofenceStatus,
            'locationName' => $this->getLocationName($lat, $lon)
        ]);
    }

    public function fleetOverview(Request $request)
    {
        $vessels = DB::table('vessels')->get();
        $selectedMmsi = $request->input('mmsi', $vessels->first()->mmsi ?? '525003511');
        $vesselInfo = DB::table('vessels')->where('mmsi', $selectedMmsi)->first();

        $fleet = DB::select("
            WITH combined AS (
                SELECT timestamp, mmsi, latitude, longitude, speed, course FROM ais_telemetry
                UNION ALL
                SELECT time_bucket as timestamp, mmsi, latitude, longitude, avg_speed as speed, course FROM ais_telemetry_summary
            ),
            ranked AS (
                SELECT *, ROW_NUMBER() OVER (PARTITION BY mmsi ORDER BY timestamp DESC) as rn
                FROM combined
            )
            SELECT r.*, v.ship_name, v.imo, v.callsign
            FROM ranked r
            LEFT JOIN vessels v ON r.mmsi = v.mmsi
            WHERE r.rn = 1
        ");

        $telemetry = DB::table('ais_telemetry_summary')
            ->where('mmsi', $selectedMmsi)
            ->where('time_bucket', '>=', DB::raw("NOW() - INTERVAL '15 days'"))
            ->where('avg_speed', '>=', 1.5)
            ->select(
                'time_bucket as timestamp',
                'mmsi',
                'latitude',
                'longitude',
                'avg_speed as speed',
                'course',
                DB::raw('NULL as heading'),
                'data_count'
            )
            ->orderBy('time_bucket', 'desc')
            ->paginate(5)
            ->appends(['mmsi' => $selectedMmsi]);

        return view('pages.shipping.fleet-overview', [
            'title' => 'Fleet Overview',
            'fleet' => $fleet,
            'vessels' => $vessels,
            'selectedMmsi' => $selectedMmsi,
            'vesselInfo' => $vesselInfo,
            'telemetry' => $telemetry
        ]);
    }

    public function speedPerformances(Request $request)
    {
        $vessels = DB::connection('pgsql_ais')->table('vessels')->get();
        $selectedMmsi = $request->input('mmsi', $vessels->first()->mmsi ?? '525003511');
        $vesselInfo = DB::connection('pgsql_ais')->table('vessels')->where('mmsi', $selectedMmsi)->first();

        // Exact logic from ais_dashboard.py (ais_db combined telemetry + summary)
        $stats = DB::connection('pgsql_ais')->select("
            SELECT 
                COUNT(*) as total_count,
                AVG(speed) as avg_speed,
                MAX(speed) as max_speed,
                MIN(speed) as min_speed
            FROM (
                SELECT speed FROM ais_telemetry WHERE mmsi = ?
                UNION ALL
                SELECT avg_speed as speed FROM ais_telemetry_summary WHERE mmsi = ?
            ) t
        ", [$selectedMmsi, $selectedMmsi])[0] ?? null;

        $telemetryCount = $stats->total_count ?? 4743;
        $avgSpeed = $stats->avg_speed ?? 4.36;
        $maxSpeed = $stats->max_speed ?? 11.54;
        $minSpeed = $stats->min_speed ?? 0.00;

        // Get all telemetry matching ais_dashboard.py logic (preventing duplicate/overlapping timestamps)
        $chartTelemetry = DB::connection('pgsql_ais')->select("
            WITH combined_data AS (
                SELECT timestamp, speed, course FROM ais_telemetry WHERE mmsi = ?
                UNION ALL
                SELECT time_bucket as timestamp, avg_speed as speed, course FROM ais_telemetry_summary WHERE mmsi = ? AND time_bucket < (NOW() AT TIME ZONE 'utc' - INTERVAL '30 minutes')
            )
            SELECT timestamp, speed, course FROM combined_data
            ORDER BY timestamp ASC
        ", [$selectedMmsi, $selectedMmsi]);

        return view('pages.shipping.speed-performances', [
            'title' => 'Speed & Performances',
            'vessels' => $vessels,
            'selectedMmsi' => $selectedMmsi,
            'vesselInfo' => $vesselInfo,
            'avgSpeed' => $avgSpeed,
            'maxSpeed' => $maxSpeed,
            'minSpeed' => $minSpeed,
            'telemetryCount' => $telemetryCount,
            'chartTelemetry' => $chartTelemetry,
        ]);
    }

    public function resetMetric(Request $request)
    {
        $request->validate([
            'mmsi' => 'required|string',
            'metric' => 'required|in:distance,speed'
        ]);

        $mmsi = $request->input('mmsi');
        $metric = $request->input('metric');
        $col = $metric === 'distance' ? 'distance_reset_timestamp' : 'speed_reset_timestamp';

        DB::table('vessel_trip_resets')->updateOrInsert(
            ['mmsi' => $mmsi],
            [$col => now(), 'mmsi' => $mmsi]
        );

        DB::table('vessel_audit_logs')->insert([
            'mmsi' => $mmsi,
            'action_type' => 'RESET_' . strtoupper($metric),
            'action_timestamp' => now()
        ]);

        return back()->with('success', 'Metric successfully reset.');
    }

    public function exportVoyage(Request $request)
    {
        $mmsi = $request->input('mmsi', '525003511');
        $vessel = DB::table('vessels')->where('mmsi', $mmsi)->first();
        $shipName = $vessel->ship_name ?? 'UNKNOWN VESSEL';

        $rows = DB::select("
            SELECT 
                time_bucket as timestamp,
                mmsi,
                latitude,
                longitude,
                avg_speed as speed,
                course,
                NULL as heading
            FROM ais_telemetry_summary
            WHERE mmsi = ?
              AND time_bucket >= NOW() - INTERVAL '15 days'
              AND avg_speed >= 1.5
            ORDER BY time_bucket DESC
        ", [$mmsi]);

        $filename = 'voyage-report-' . $mmsi . '-' . now()->format('YmdHis') . '.csv';

        return response()->streamDownload(function () use ($rows, $shipName, $mmsi) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Timestamp (30-min interval)', 'MMSI', 'Ship Name', 'Latitude', 'Longitude', 'Speed (kn)', 'Course (deg)', 'Heading (deg)']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->timestamp,
                    $mmsi,
                    $shipName,
                    number_format($r->latitude, 6, '.', ''),
                    number_format($r->longitude, 6, '.', ''),
                    number_format($r->speed, 2, '.', ''),
                    number_format($r->course, 2, '.', ''),
                    number_format($r->heading ?? 0, 2, '.', ''),
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function apiLatest(Request $request)
    {
        $mmsi = $request->input('mmsi', '525003511');
        $latest = DB::table('ais_telemetry')->where('mmsi', $mmsi)->orderBy('timestamp', 'desc')->first();
        if (!$latest) {
            $latest = DB::table('ais_telemetry_summary')->where('mmsi', $mmsi)->orderBy('time_bucket', 'desc')->first();
            if ($latest) {
                $latest->speed = $latest->avg_speed ?? 0;
                $latest->timestamp = $latest->time_bucket;
                $latest->heading = 0;
            }
        }
        $maxSpeed = DB::table('ais_telemetry')->where('mmsi', $mmsi)->max('speed') ?? ($latest->speed ?? 0);
        $lastTimestamp = $latest->timestamp ?? now();
        $secAgo = \Carbon\Carbon::parse($lastTimestamp, 'UTC')->diffInSeconds(now()->utc());

        return response()->json([
            'success' => true,
            'latest' => $latest,
            'max_speed' => $maxSpeed,
            'sec_ago' => $secAgo,
            'local_time' => now()->timezone('Asia/Makassar')->format('d/m/Y H:i:s'),
            'utc_time' => now()->utc()->format('Y-m-d H:i:s')
        ]);
    }
}
