<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('app:prune-service-data')->dailyAt('02:30');
