<?php
include_once 'includes/include.php';
class Salle {
    private int $id;
    private string $nom;
    private string $description;
    private string $question;
    private bool $reponse;

    public function __construct(int $id, string $nom, string $description, string $question, bool $reponse) {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->question = $question;
        $this->reponse = $reponse;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getQuestion(): string {
        return $this->question;
    }

    public function setQuestion(string $question): void {
        $this->question = $question;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getReponse(): bool {
        return $this->reponse;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    public function setDescription(string $description): void {
        $this->description = $description;
    }

    public function setReponse(bool $reponse): void {
        $this->reponse = $reponse;
    }

    


}