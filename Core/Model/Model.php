<?php

namespace Core\Model;

use Core\Database\Database;

class Model
{
    /** Nom de la table */
    protected $table;

    /** Colonnes que create() accepte (liste blanche : les clés de formulaire ne deviennent plus des colonnes) */
    protected array $fillable = [];

    /** @var Database */
    protected $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Enregistre une ligne dans la BDD (seules les colonnes de $fillable sont prises en compte).
     */
    public function create(array $data): int
    {
        $columns = [];
        $params = [];
        foreach ($this->fillable as $column) {
            if (array_key_exists($column, $data)) {
                $columns[] = "`$column`";
                $params[] = ($data[$column] === '') ? null : $data[$column]; // champ optionnel vide => NULL
            }
        }
        $placeholders = implode(',', array_fill(0, count($columns), '?'));
        $this->db->postData("INSERT INTO `$this->table` (" . implode(',', $columns) . ") VALUES ($placeholders)", $params);
        return $this->db->lastInsertId();
    }

    /**
     * Met à jour les colonnes autorisées d'une ligne.
     */
    public function updateById(int $id, array $data): void
    {
        $sets = [];
        $params = [];
        foreach ($this->fillable as $column) {
            if (array_key_exists($column, $data)) {
                $sets[] = "`$column` = ?";
                $params[] = ($data[$column] === '') ? null : $data[$column];
            }
        }
        if (!$sets) {
            return;
        }
        $params[] = $id;
        $this->db->postData("UPDATE `$this->table` SET " . implode(', ', $sets) . " WHERE id = ?", $params);
    }

    public function readAll(): array
    {
        return $this->db->getData("SELECT * FROM `$this->table`");
    }

    public function readOne(int $id): ?object
    {
        $result = $this->db->getData("SELECT * FROM `$this->table` WHERE id = ?", true, [$id]);
        return $result ?: null;
    }

    public function delete(int $id): void
    {
        $this->db->postData("DELETE FROM `$this->table` WHERE id = ?", [$id]);
    }

    /**
     * Récupère un utilisateur en fonction de son e-mail (tables user_part / user_pro).
     */
    public function getUserByEmail(string $email): ?object
    {
        $result = $this->db->getData("SELECT * FROM `$this->table` WHERE email = ?", true, [$email]);
        return $result ?: null;
    }

    public function emailExists(string $email): bool
    {
        return (bool) $this->db->getData("SELECT id FROM `$this->table` WHERE email = ?", true, [$email]);
    }
}
