<?php

namespace ErpZen\Hrm\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use ErpZen\Hrm\Models\Attendance;

class DestroyAttendance
{
    use Dispatchable, SerializesModels;

    public function __construct(
          public Attendance $attendance
    )
    {
        //
    }
}