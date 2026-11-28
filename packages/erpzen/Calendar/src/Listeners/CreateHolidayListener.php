<?php

namespace ErpZen\Calendar\Listeners;

use ErpZen\Calendar\Models\CalenderUtility;
use ErpZen\Hrm\Events\CreateHoliday;

class CreateHolidayListener
{
    public function handle(CreateHoliday $event)
    {
        if (module_is_active('Calendar') && $event->request->get('sync_to_google_calendar') == true) {
            $calendarHoliday = $event->holiday;
            $calendarRequest = $event->request;

            $type = 'holiday';
            $calendarHoliday->title = $calendarRequest->name;
            $calendarHoliday->start_date = $calendarRequest->start_date;
            $calendarHoliday->end_date = $calendarRequest->end_date;

            CalenderUtility::addCalendarData($calendarHoliday, $type, $calendarHoliday->created_by);
        }
    }
}
