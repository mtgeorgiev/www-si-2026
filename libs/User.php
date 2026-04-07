<?php

namespace libs;

class User {

    public static function getFullUsername(\models\User $user): string {
        return $user->getFirstName() . ' ' . $user->getLastName();
    }
}
