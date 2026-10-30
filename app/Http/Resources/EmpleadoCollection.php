<?php



namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class EmpleadoCollection extends ResourceCollection
{
    public $collects = EmpleadoResource::class;
}
