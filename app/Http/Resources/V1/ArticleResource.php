<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public static $wrap = 'articles';

    public function toArray($request)
    {
        return [
            'type' => 'articles',
            'id' => $this->id,
            'attribute' => [
                'title' => $this->title,
                'slug' => $this->slug,
                'created_at' => $this->created_at
            ],
            'relationships' => [
                'author' => AuthorResource::make($this->author)
            ],
            'links' => [
                'self' => route('article.show', $this->id),
                'related' => route('article.show', $this->slug),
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
