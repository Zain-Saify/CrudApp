namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Item extends Model
{
    use HasFactory;

    protected $editable = [
        'uuid',
        'name',
        'description',
        'code',
        'status',
    ];

    protected static function generate()
    {
        static::creating(function ($item) {
            $item->uuid = Str::uuid();
        });
    }
}
