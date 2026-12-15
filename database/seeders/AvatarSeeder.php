<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class AvatarSeeder extends Seeder
{
    /**
     * Give every supervisor a deterministic initial-based SVG avatar so the
     * demo shows photos in supervisor match cards without external images.
     */
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('avatars');

        User::where('role', 'supervisor')->get()->each(function (User $supervisor) {
            $initial = strtoupper(substr(trim($supervisor->name), 4, 1)) ?: 'F';
            $hue = (int) (fmod(abs(crc32($supervisor->name)) / 100000, 360));

            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="256" height="256" viewBox="0 0 256 256">
  <rect width="256" height="256" fill="hsl({$hue}, 48%, 80%)"/>
  <circle cx="128" cy="104" r="44" fill="hsl({$hue}, 40%, 42%)"/>
  <path d="M 48 232 C 48 168 96 156 128 156 C 160 156 208 168 208 232 Z" fill="hsl({$hue}, 40%, 42%)"/>
  <text x="128" y="130" text-anchor="middle" font-family="Georgia, serif" font-size="72" font-weight="600" fill="hsl({$hue}, 45%, 92%)">{$initial}</text>
</svg>
SVG;

            $path = 'avatars/' . strtolower(str_replace(' ', '-', $supervisor->staff_or_student_id)) . '.svg';
            Storage::disk('public')->put($path, $svg);

            $supervisor->profile_photo_path = $path;
            $supervisor->save();
        });
    }
}
