<?php

namespace App\Enums;

enum ViolationType: string
{
    case TAB_SWITCH = 'tab_switch';
    case WINDOW_BLUR = 'window_blur';
    case FULLSCREEN_EXIT = 'fullscreen_exit';
    case COPY_ATTEMPT = 'copy_attempt';
    case RIGHT_CLICK = 'right_click';
    case SCREENSHOT_ATTEMPT = 'screenshot_attempt';
    case FACE_MISSING = 'face_missing';
    case MULTIPLE_FACES = 'multiple_faces';
    case DEVTOOLS_OPEN = 'devtools_open';

    public function label(): string
    {
        return match ($this) {
            self::TAB_SWITCH => 'Perpindahan Tab Browser',
            self::WINDOW_BLUR => 'Keluar dari Jendela Tes',
            self::FULLSCREEN_EXIT => 'Keluar Mode Layar Penuh',
            self::COPY_ATTEMPT => 'Percobaan Copy/Paste',
            self::RIGHT_CLICK => 'Klik Kanan Terblokir',
            self::SCREENSHOT_ATTEMPT => 'Percobaan Tangkapan Layar',
            self::FACE_MISSING => 'Wajah Tidak Terdeteksi',
            self::MULTIPLE_FACES => 'Terdeteksi Lebih dari Satu Wajah',
            self::DEVTOOLS_OPEN => 'Developer Tools Terdeteksi',
        };
    }

    public function severity(): int
    {
        return match ($this) {
            self::RIGHT_CLICK => 1,
            self::COPY_ATTEMPT, self::WINDOW_BLUR => 2,
            self::TAB_SWITCH, self::FULLSCREEN_EXIT, self::FACE_MISSING => 3,
            self::SCREENSHOT_ATTEMPT, self::MULTIPLE_FACES, self::DEVTOOLS_OPEN => 4,
        };
    }
}
