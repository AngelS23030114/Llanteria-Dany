<?php



namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProveedorCollection extends ResourceCollection
{
    public $collects = ProveedorResource::class;
}
