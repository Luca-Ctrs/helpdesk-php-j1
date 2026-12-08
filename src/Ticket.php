<?php

class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->title = self::validateTitle($title);
        $this->description = $description;
        $this->priority = self::validatePriority($priority);
        $this->status = self::validateStatus($status);
    }






    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }






    public function display(): void
    {
        echo 'Ticket #' . $this->id . PHP_EOL;
        echo '  Titre       : ' . $this->title . PHP_EOL;
        echo '  Description : ' . $this->description . PHP_EOL;
        echo '  Priorité    : ' . $this->priority . PHP_EOL;
        echo '  État        : ' . $this->status . PHP_EOL;
    }

    public function changeTitle(string $newTitle): void
    {
        $this->title = self::validateTitle($newTitle);
    }

    public function changePriority(string $priority): void
    {
        $this->priority = self::validatePriority($priority);
    }

    public function changeStatus(string $status): void
    {
        $this->status = self::validateStatus($status);
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }


    




    

    private static function validateTitle(string $title): string
    {
        $title = trim($title);

        if ($title === '') {
            throw new InvalidArgumentException('Titre invalide : il ne doit pas etre vide.');
        }

        return $title;
    }

    private static function validateStatus(string $status): string
    {
        if (!in_array($status, ['ouvert', 'en_cours', 'ferme'], true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

        return $status;
    }

    
    private static function validatePriority(string $priority): string
    {
        if (!in_array($priority, ['basse', 'normale', 'haute', 'critique'], true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }
        return $priority;
    }
}
