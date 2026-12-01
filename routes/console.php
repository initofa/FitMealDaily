<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('fitmeal:batalkan-kadaluarsa')->hourly();
Schedule::command('fitmeal:terima-otomatis')->hourly();
