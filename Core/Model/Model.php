<?php

namespace Core\Model;

use Core\Database\Database;

class Model
{

    /**
     * Nom de la table
     *
     * @var string
     */
    protected $table;

    /**
     * Connexion à la BDD
     *
     * @var Database
     */
    protected $db;

    /**
     * Connexion à la BDD
     */
    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Enregistre une ligne dans la BDD
     *
     * @param array $data
     */
    public function create(array $data)
    {
        // On récupère les informations d'un formulaire
        // Ces informations sont dans le $_POST avec le name des input

        // Les noms de colonnes viennent des clés du formulaire : on n'accepte que [a-zA-Z0-9_]
        // et les valeurs passent par une requête préparée.
        $statement = "INSERT INTO $this->table (";
        $values = "VALUES (";
        $params = [];
        foreach ($data as $key => $value) {
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $key)) {
                continue;
            }
            $statement .= $key . ",";
            $values .= "?,";
            $params[] = ($value === '') ? null : $value; // champ optionnel vide => NULL
        }
        $statement = substr($statement, 0, -1) . ") ";
        $values = substr($values, 0, -1) . ")";

        $statement .= $values;
        $this->db->postData($statement, $params);

    }

    /**
     * Récupère l'ensemble des informations d'une table dans la BDD
     *
     * @return array
     */
    public function readAll(): array
    {
        return $this->db->getData("SELECT * FROM $this->table");
    }

    /**
     * Récupère une ligne d'une table dans la BDD
     *
     * @param integer $id
     * @return object|null
     */
    public function readOne(int $id): ?object
    {
        $result = $this->db->getData("SELECT * FROM $this->table WHERE id = ?", true, [$id]);
        return $result ?: null;
    }

    /**
     * Supprime une ligne d'une table dans la BDD
     *
     * @param int $id
     * @return void
     */
    public function delete(int $id)
    {
        $statement = "DELETE FROM $this->table WHERE id = ?";
        $this->db->postData($statement, [$id]);
    }

    /**
     * Récupère l'id d'un utilisateur en fonction de son email
     *
     * @param string $string
     * @return object
     */
    public function getIdByMail(string $string)
    {
        return $this->db->getData("SELECT id FROM $this->table WHERE email = ?", false, [$string]);
    }

    public function update($loca)
    {
        $id = $_SESSION['user']['id'];

        $statement = "UPDATE user_pro SET lat = ?, lon = ? WHERE id = ?";
        $this->db->postData($statement, [$loca['lat'], $loca['lon'], $id]);
    }
}