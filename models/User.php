<?php

namespace models;

class User implements \JsonSerializable {

    private $email;
    private $firstName;
    private $lastName;
    private $password;

    public function __construct(string $email, string $firstName, string $lastName, string $password = null) {
        $this->email = $email;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->password = $password;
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

    public function getPassword(): ?string {
        return $this->password;
    }

    public function jsonSerialize(): array {
        return [
            'email' => $this->email,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
        ];
    }

    public static function fromDbData(array|null $data): ?User {
       
        if ($data == null) {
            return null;
        }

        return new User(
            $data['email'],
            $data['first_name'],
            $data['last_name'],
            $data['password']
        );
    }
}