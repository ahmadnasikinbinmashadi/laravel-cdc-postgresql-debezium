<?php

namespace App\Listeners;

use App\Events\EmployeeDataReceived;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Employee;
use Illuminate\Support\Facades\Log;

class SyncEmployeeData implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(EmployeeDataReceived $event): void
    {
        // Extract the employee data from the event
        $data = json_decode($event->data);

        Employee::updateOrCreate(['id' => $data->employee_id], [
            'name' => $data->name,
            'address' => $data->address
        ]);

        Log::info('Employee data synchronized: ' . $data->employee_id);
    }
}
