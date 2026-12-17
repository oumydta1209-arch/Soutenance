<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pme extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'company_name', 'logo', 'cover_image', 'sector', 'region', 'ninea', 'whatsapp', 'website',
        'facebook', 'instagram', 'tiktok', 'linkedin', 'x', 'opening_hours', 'gallery',
        'lat', 'lng', 'description', 'years_experience', 'address', 'intervention_zone',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'gallery' => 'array',
            'opening_hours' => 'array',
        ];
    }

    // --- Relations ---

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favoritedBy()
    {
        return $this->hasMany(Favorite::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function profileViews()
    {
        return $this->hasMany(ProfileView::class);
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    // --- Helpers ---

    /**
     * URL du logo ou avatar de l'entreprise (ou fallback UI Avatars).
     */
    public function logoUrl(): string
    {
        if (!empty($this->logo)) {
            return $this->logo;
        }

        if ($this->user && !empty($this->user->avatar)) {
            return $this->user->avatar;
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->company_name) . '&background=008B8B&color=fff&size=128&bold=true';
    }

    /**
     * URL de la photo de couverture / bannière de l'entreprise.
     * Si la PME a téléversé sa propre couverture, on l'utilise.
     * Sinon, on associe automatiquement une magnifique photo haute résolution correspondant précisément à son secteur d'activité.
     */
    public function coverImageUrl(): string
    {
        if (!empty($this->cover_image)) {
            return $this->cover_image;
        }

        return self::defaultCoverForSector($this->sector);
    }

    /**
     * Image de couverture thématique spécifique par secteur d'activité.
     */
    public static function defaultCoverForSector(?string $sector): string
    {
        $sectorCovers = [
            'Automobile' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1400&q=80',
            'Automobile (Vente et Location)' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1400&q=80',
            'Mécanique Auto' => 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=1400&q=80',
            'Garage' => 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=1400&q=80',
            'Plomberie' => 'https://images.unsplash.com/photo-1585704032915-c3400ca199e7?w=1400&q=80',
            'Électricité' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?w=1400&q=80',
            'Menuiserie' => 'https://images.unsplash.com/photo-1538688525198-9b88f6f53126?w=1400&q=80',
            'Peinture' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=1400&q=80',
            'Maçonnerie' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186156a?w=1400&q=80',
            'BTP' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1400&q=80',
            'Construction' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1400&q=80',
            'Informatique' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=1400&q=80',
            'Développement Web' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1400&q=80',
            'Santé' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1400&q=80',
            'Clinique' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1400&q=80',
            'Médical' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1400&q=80',
            'Pharmacie' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=1400&q=80',
            'Éducation' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1400&q=80',
            'Formation' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1400&q=80',
            'Restauration' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1400&q=80',
            'Traiteur' => 'https://images.unsplash.com/photo-1555244162-803834f70033?w=1400&q=80',
            'Hôtellerie' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1400&q=80',
            'Couture' => 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=1400&q=80',
            'Mode' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1400&q=80',
            'Coiffure' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1400&q=80',
            'Beauté' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?w=1400&q=80',
            'Esthétique' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1400&q=80',
            'Agriculture' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?w=1400&q=80',
            'Élevage' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?w=1400&q=80',
            'Agroalimentaire' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=1400&q=80',
            'Transport' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1400&q=80',
            'Logistique' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1400&q=80',
            'Livraison' => 'https://images.unsplash.com/photo-1616401784845-180882ba9ba8?w=1400&q=80',
            'Immobilier' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1400&q=80',
            'Nettoyage' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=1400&q=80',
            'Entretien' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=1400&q=80',
            'Sécurité' => 'https://images.unsplash.com/photo-1557597774-9d273605dfa9?w=1400&q=80',
            'Gardiennage' => 'https://images.unsplash.com/photo-1557597774-9d273605dfa9?w=1400&q=80',
            'Événementiel' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=1400&q=80',
            'Design' => 'https://images.unsplash.com/photo-1542744094-3a31727221eb?w=1400&q=80',
            'Graphisme' => 'https://images.unsplash.com/photo-1542744094-3a31727221eb?w=1400&q=80',
            'Marketing' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1400&q=80',
            'Comptabilité' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1400&q=80',
            'Finance' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1400&q=80',
            'Juridique' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=1400&q=80',
            'Photographie' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1400&q=80',
            'Vidéo' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1400&q=80',
            'Climatisation' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?w=1400&q=80',
            'Froid' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?w=1400&q=80',
            'Serrurerie' => 'https://images.unsplash.com/photo-1582139329536-e7284fece509?w=1400&q=80',
            'Métallerie' => 'https://images.unsplash.com/photo-1582139329536-e7284fece509?w=1400&q=80',
            'Pressing' => 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?w=1400&q=80',
            'Fleuriste' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=1400&q=80',
            'Jardinage' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=1400&q=80',
        ];

        if (!$sector) {
            return 'https://images.unsplash.com/photo-1542744094-3a31727221eb?w=1400&q=80';
        }

        $cleanSector = trim($sector);
        if (isset($sectorCovers[$cleanSector])) {
            return $sectorCovers[$cleanSector];
        }

        $normalizedInput = \Illuminate\Support\Str::ascii(mb_strtolower($cleanSector));

        foreach ($sectorCovers as $key => $coverUrl) {
            $normalizedKey = \Illuminate\Support\Str::ascii(mb_strtolower($key));
            if (str_contains($normalizedInput, $normalizedKey) || str_contains($normalizedKey, $normalizedInput)) {
                return $coverUrl;
            }
        }

        return 'https://images.unsplash.com/photo-1542744094-3a31727221eb?w=1400&q=80';
    }

    /**
     * Retourne la liste nettoyée et normalisée des images de la galerie de l'entreprise.
     */
    public function galleryImages(): array
    {
        $gallery = is_array($this->gallery) ? $this->gallery : [];
        $cleaned = [];

        foreach ($gallery as $img) {
            if (!is_string($img)) continue;
            $img = trim($img);
            if (empty($img)) continue;

            // Si c'est une URL de moteur d'images (Bing/Google) avec mediaurl/imgurl imbriqué
            if (str_contains($img, 'mediaurl=') || str_contains($img, 'imgurl=')) {
                $parsed = parse_url($img);
                if (!empty($parsed['query'])) {
                    parse_str($parsed['query'], $queryParams);
                    if (!empty($queryParams['mediaurl'])) {
                        $img = $queryParams['mediaurl'];
                    } elseif (!empty($queryParams['imgurl'])) {
                        $img = $queryParams['imgurl'];
                    }
                }
            }

            // Normalisation des chemins relatifs
            if (str_starts_with($img, 'storage/')) {
                $img = '/' . $img;
            } elseif (str_starts_with($img, 'pme/')) {
                $img = '/storage/' . $img;
            }

            $cleaned[] = $img;
        }

        return array_values(array_unique($cleaned));
    }

    /**
     * Note moyenne calculée à partir des avis liés à cette PME.
     */
    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    public function reviewsCount(): int
    {
        return $this->reviews()->count();
    }
}
