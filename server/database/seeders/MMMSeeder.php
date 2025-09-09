<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MascotaMMM;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MMMSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (User::where('name','MMM1')->count()==0)
        {
            $u1= new User;
            $u1->name='MMM1';
            $u1->email='MMM1@email.MMM';
            $u1->password = Hash::make('MMM1');
            $u1->email_verified_at = now();
            $u1->save();
        }
        if (isset($u1) && MascotaMMM::where('nombre','Abogato')->count()==0)
        {
            $m1= new MascotaMMM;
            $m1->user_id=$u1 -> id;
            $m1->nombre='Abogato';
            $m1->descripcion = 'Gato negro que viste con sombrero y gabardina';
            $m1->tipo = 'Gato';
            $m1->publica = 'Si';
            $m1->megusta = 200;
            $m1->save();
        }
        if (isset($u1) && MascotaMMM::where('nombre','Arigato')->count()==0)
        {
            $m2= new MascotaMMM;
            $m2->user_id=$u1 -> id;
            $m2->nombre='Arigato';
            $m2->descripcion = 'Gato blanco de ojos negros, viste con kimono de flores';
            $m2->tipo = 'Gato';
            $m2->publica = 'No';
            $m2->megusta = 100;
            $m2->save();
        }
        if (User::where('name','MMM2')->count()==0)
        {
            $u2= new User;
            $u2->name='MMM2';
            $u2->email='MMM2@email.MMM';
            $u2->password = Hash::make('MMM1');
            $u2->email_verified_at = now();
            $u2->save();
        }
        if (isset($u2) && MascotaMMM::where('nombre','Agallas')->count()==0)
        {
            $m3= new MascotaMMM;
            $m3->user_id=$u2 -> id;
            $m3->nombre='Agallas';
            $m3->descripcion = 'Perro de color rosa con mirada triste y orejas caidas';
            $m3->tipo = 'Perro';
            $m3->publica = 'No';
            $m3->megusta = 0;
            $m3->save();
        }
        if (isset($u2) && MascotaMMM::where('nombre','Donatello')->count()==0)
        {
            $m4= new MascotaMMM;
            $m4->user_id=$u2 -> id;
            $m4->nombre='Donatello';
            $m4->descripcion = 'Tortuga verde, viste con antifaz morado y traje ninja';
            $m4->tipo = 'Tortuga';
            $m4->publica = 'Si';
            $m4->megusta = 1000;
            $m4->save();
        }
    }
}
