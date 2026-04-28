<?php

namespace models;

class User implements \JsonSerializable {

    private $email;
    private $firstName;
    private $lastName;

    public function __construct(string $email, string $firstName, string $lastName) {
        $this->email = $email;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getFirstName(): string {
        return $this->firstName;
    }

    public function getLastName(): string {
        return $this->lastName;
    }

    public function getFullName(): string {
        return $this->firstName . ' ' . $this->lastName;
    }

    public function jsonSerialize(): array {
        return [
            'email' => $this->email,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
        ];
    }

    public static function fromDbData(array $data): User {
        return new User(
            $data['email'],
            $data['first_name'],
            $data['last_name']
        );
    }
}