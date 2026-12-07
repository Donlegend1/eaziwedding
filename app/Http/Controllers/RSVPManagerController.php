<?php

namespace App\Http\Controllers;

use App\Models\Wedding;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RSVPManagerController extends Controller
{
    public function index(Request $request, Wedding $wedding)
    {
        $attendance = $request->query('attendance');

        $rsvps = $wedding->rsvps()
            ->when(in_array($attendance, ['yes', 'no'], true), function ($query) use ($attendance) {
                $query->where('attendance', $attendance);
            })
            ->latest()
            ->get();

        if ($request->query('export') === 'csv') {
            return $this->exportCsv($wedding, $rsvps);
        }

        $attending = $wedding->rsvps()->where('attendance', 'yes')->count();
        $declined = $wedding->rsvps()->where('attendance', 'no')->count();
        $guestCount = (int) $wedding->rsvps()->where('attendance', 'yes')->sum('guests');

        return view('couplespages.rsvp-manager.index', compact(
            'wedding',
            'rsvps',
            'attendance',
            'attending',
            'declined',
            'guestCount'
        ));
    }

    private function exportCsv(Wedding $wedding, $rsvps): StreamedResponse
    {
        $filename = $wedding->slug.'-rsvps.csv';

        return response()->streamDownload(function () use ($rsvps) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Attendance', 'Guests', 'Message', 'Submitted']);

            foreach ($rsvps as $rsvp) {
                fputcsv($handle, [
                    $rsvp->name,
                    $rsvp->email,
                    $rsvp->attendance,
                    $rsvp->guests,
                    $rsvp->message,
                    $rsvp->created_at?->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
