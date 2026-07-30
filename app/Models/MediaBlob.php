<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Copie durable (en base) d'un fichier uploadé sur le disque "public".
 * Voir App\Support\MediaVault pour la logique de sauvegarde/restauration.
 */
class MediaBlob extends Model
{
    protected $guarded = [];
}
