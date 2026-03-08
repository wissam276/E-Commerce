<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ArticleCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'data ' => $this->collection,
            'links' => [
                'youTube' => 'https://www.youtube.com/'
            ]
        ];
    }
    public function with($request)
    {
        return [
            'satus' => 'success'
        ];
    }
    public function withResponse($request, $response)
    {
        $response->header('accept', 'application/json');
    }
}
