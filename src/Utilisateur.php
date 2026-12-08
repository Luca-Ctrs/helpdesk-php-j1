<?php

class Utilisateur
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;

    public function __construct(int $id, string $nom, string $prenom, string $email)
    {
        $this->id = $id;
        $this->nom = self::validateName($nom, 'nom');
        $this->prenom = self::validateName($prenom, 'prenom');
        $this->email = self::validateEmail($email);
    }

    
    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getFullName(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function changeEmail(string $newEmail): void
    {
        $this->email = self::validateEmail($newEmail);
    }

    public function display(): void
    {
        echo 'Utilisateur #' . $this->id . PHP_EOL;
        echo '  Nom    : ' . $this->nom . PHP_EOL;
        echo '  Prénom : ' . $this->prenom . PHP_EOL;
        echo '  E-mail : ' . $this->email . PHP_EOL;
    }

    private static function validateName(string $value, string $field): string
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException('Valeur invalide pour le champ ' . $field . '.');
        }

        return $value;
    }

    private static function validateEmail(string $email): string
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        return $email;
    }
}
