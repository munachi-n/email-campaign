<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = [
        'name',
        'subject',
        'body',
        'variables',
    ];

    protected $casts = [
        'variables' => 'array',
    ];

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }

    public function render(array $data): string
    {
        $body = $this->body;
        foreach ($this->variables as $var) {
            $body = str_replace('{{' . $var . '}}', $data[$var] ?? '', $body);
        }
        return $body;
    }
}
