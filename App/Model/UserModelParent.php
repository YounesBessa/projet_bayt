<?php
namespace App\Model;

use Core\Model\Model;

/** Parents (table user_part). */
class UserModelParent extends Model
{
    protected $table = "user_part";

    protected array $fillable = ['nom', 'prenom', 'tel_portable', 'tel_fixe', 'email', 'mot_de_passe', 'role'];
}
