<?php

namespace App\Handlers;

class LfmConfigHandler extends \UniSharp\LaravelFilemanager\Handlers\ConfigHandler
{
    public function userField()
    {
        $user = auth()->user();

        if (!$user) {
            return null;
        }

        if ($user->role_id == 3) {
            return 'user_' . $user->id;
        }

        if (session()->has('current_shop_id')) {
            return session('current_shop_id');
        }

        $shop = generaleSetting('shop');

        if ($shop) {
            return $shop->id;
        }

        return null;
    }



    public function baseDirectory()
    {
        return 'public';
    }
}
