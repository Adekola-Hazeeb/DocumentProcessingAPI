<?php
use Illuminate\Support\Facades\Schedule;

Schedule::command('add-daily-interest')->everyMinute();
