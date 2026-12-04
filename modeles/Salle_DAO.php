<?php
include_once 'includes/include.php';
class Salle_DAO {
    private PDO $connexion;

    public function __construct(PDO $connexion) {
        $this->connexion = $connexion;
    }

    public function getSalleById(int $id): ?Salle {
        $stmt = $this->connexion->prepare("SELECT * FROM salles WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Salle(
                (int)$row['id'],
                $row['nom'],
                $row['description'],
                $row['question'],
                (bool)$row['reponse']
            );
        }

        return null;
    }

    public function getAllSalles(): array {
        $stmt = $this->connexion->query("SELECT * FROM salles");
        $salles = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $salles[] = new Salle(
                (int)$row['id'],
                $row['nom'],
                $row['description'],
                $row['question'],
                (bool)$row['reponse']
            );
        }

        return $salles;
    }

    public function hydrate(Salle $salle, array $data): void {
        if (isset($data['id'])) {
            $salle->setId((int)$data['id']);
        }
        if (isset($data['nom'])) {
            $salle->setNom($data['nom']);
        }
        if (isset($data['description'])) {
            $salle->setDescription($data['description']);
        }
        if (isset($data['question'])) {
            $salle->setQuestion($data['question']);
        }
        if (isset($data['reponse'])) {
            $salle->setReponse((bool)$data['reponse']);
        }
    }

    public function hydrateAll(array $data): array {
        $salles = [];
        foreach ($data as $row) {
            $salle = new Salle(0, '', '', '', false); // Crée une instance vide
            $this->hydrate($salle, $row);
            $salles[] = $salle;
        }
        return $salles;
    }

    
}

