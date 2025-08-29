<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SpecialWeapon>
 */
class SpecialWeaponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
$weapons = [
    'Batarang',
    'Grapple Gun',
    'Smoke Pellet',
    'Explosive Gel',
    'Batclaw',
    'Batmobile',
    'Batpod',
    'Batwing',
    'Batboat',
    'Shock Gloves',
    'Sticky Bomb Gun',
    'Disruptor',
    'Remote Electrical Charge',
    'Cryo Capsule',
    'Thermal Gloves',
    'EMP Grenade',
    'Bat-Sword',
    'Bat-Shield',
    'Flashbang',
    'Mini Bat-Drones',
    'Napalm Capsules',
    'Taser Knuckles',
    'Net Launcher',
    'Bat-Flare',
    'Bat-Net',
    'Bat-Mines',
    'Bat-Tracer',
    'Bat-Sonic Device',
    'Bat-Laser Cutter',
    'Gas Mask Rebreather',
    'Glider Cape',
    'Magnetic Grappler',
    'EMP Batarang',
    'Exploding Batarang',
    'Remote-Controlled Batarang',
    'Shuriken Batstars',
    'Knockout Gas Capsule',
    'Freeze Grenade',
    'Holographic Projector',
    'Bat-Cuffs',
    'Tracking Device',
    'Bat-Taser',
    'Sleep Dart Gun',
    'Electro-Batarang',
    'Heat-Seeking Batarang',
    'Bat-Whip',
    'Bat-Knuckles',
    'Sonic Bat Grenade',
    'Stun Baton',
    'Smoke Cloak Projector',
    'Bat-EMP Drone',
    'Bat-Spear',
    'Fire Extinguisher Capsule',
    'Mini Bat-Rockets',
    'Bat-Cam',
    'Adhesive Foam Gun',
    'Bat-Gloves with Claws',
    'Bat-Lockpick Set',
    'High-Frequency Emitter',
    'Explosive Smoke Pellet',
    'Remote Mine Detonator',
    'Collapsible Staff',
    'Bat-Grapnel Launcher',
    'Bat-Drone with Camera',
    'Pulse Grenade',
    'Electric Bola',
    'Bat-Infrared Goggles',
    'Bat-Acoustic Gun',
    'Bat-Explosive Disc',
    'Sonic Pulse Batarang',
    'Bat-Poison Gas Capsule',
    'EMP Shockwave Device',
    'Remote Drone Bomb',
    'Bat-Pulse Staff',
    'Bat-Dagger',
    'Thermal Vision Batarang',
    'Grapple Hook Gun',
    'Bat-Cable Launcher',
    'Magnetic Explosive Gel',
    'Freeze Foam Capsule',
    'Bat-Boomerang',
    'Cryo-Batarang',
    'Stun Gas Grenade',
    'Adhesive Explosive Charge',
    'Remote Bat-Robot',
    'Bat-Stealth Blade',
    'EMP Shockwave Batarang',
    'Acid Capsule',
    'Bat-Nanobot Swarm',
    'Bat-Silenced Dart Gun',
    'Micro EMP Device',
    'Bat-Harpoon Launcher',
    'Bat-Razor Wire',
    'Bat-Energy Blade',
];
        return [
            'name'=>fake()->unique()->randomElement($weapons),
            'description'=>fake()->paragraph(10),
            'damage'=>fake()->numberBetween(1,100),
        ];
    }
}
