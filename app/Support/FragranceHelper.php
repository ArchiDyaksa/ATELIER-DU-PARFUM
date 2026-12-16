<?php

namespace App\Support;

use App\Models\Perfume;

class FragranceHelper
{
    /**
     * Map fragrance notes to photorealistic ingredient thumbnails.
     */
    public static function getNoteThumbnail(string $note): string
    {
        $n = strtolower(trim($note));
        $clean = preg_replace('/[^a-z0-9_-]/', '', str_replace([' ', '-'], '_', $n));

        // Check if user placed a custom note image in public/images/notes/
        $extensions = ['jpg', 'png', 'jpeg', 'webp', 'svg'];
        foreach ($extensions as $ext) {
            $localPath = public_path("images/notes/{$clean}.{$ext}");
            if (file_exists($localPath)) {
                return asset("images/notes/{$clean}.{$ext}");
            }
        }

        $images = [
            'cardamom' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=120&auto=format&fit=crop&q=80',
            'bergamot' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=120&auto=format&fit=crop&q=80',
            'mandarin' => 'https://images.unsplash.com/photo-1557800636-894a64c1696f?w=120&auto=format&fit=crop&q=80',
            'lemon' => 'https://images.unsplash.com/photo-1533038590840-1cde6e668a91?w=120&auto=format&fit=crop&q=80',
            'grapefruit' => 'https://images.unsplash.com/photo-1577234286642-fc512a5f8f11?w=120&auto=format&fit=crop&q=80',
            'orange' => 'https://images.unsplash.com/photo-1582979512210-99b6a53386f9?w=120&auto=format&fit=crop&q=80',
            'apple' => 'https://images.unsplash.com/photo-1619546813926-a78fa6372cd2?w=120&auto=format&fit=crop&q=80',
            'pineapple' => 'https://images.unsplash.com/photo-1550258987-190a2d41a8ba?w=120&auto=format&fit=crop&q=80',
            'mango' => 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=120&auto=format&fit=crop&q=80',
            'peach' => 'https://images.unsplash.com/photo-1595152772835-219674b2a8a6?w=120&auto=format&fit=crop&q=80',
            'coffee' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=120&auto=format&fit=crop&q=80',
            'dates' => 'https://images.unsplash.com/photo-1596704017254-9b121068fb31?w=120&auto=format&fit=crop&q=80',
            'honey' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=120&auto=format&fit=crop&q=80',
            'hazelnut' => 'https://images.unsplash.com/photo-1508061253366-f7da158b6d46?w=120&auto=format&fit=crop&q=80',
            'almond' => 'https://images.unsplash.com/photo-1508061253366-f7da158b6d46?w=120&auto=format&fit=crop&q=80',
            'cinnamon' => 'https://images.unsplash.com/photo-1509358271058-acd22cc93898?w=120&auto=format&fit=crop&q=80',
            'vanilla' => 'https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=120&auto=format&fit=crop&q=80',
            'caramel' => 'https://images.unsplash.com/photo-1582293041079-7814c2f12063?w=120&auto=format&fit=crop&q=80',
            'amber' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=120&auto=format&fit=crop&q=80',
            'sandalwood' => 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?w=120&auto=format&fit=crop&q=80',
            'cedar' => 'https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?w=120&auto=format&fit=crop&q=80',
            'oud' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=120&auto=format&fit=crop&q=80',
            'leather' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=120&auto=format&fit=crop&q=80',
            'suede' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=120&auto=format&fit=crop&q=80',
            'rose' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=120&auto=format&fit=crop&q=80',
            'lavender' => 'https://images.unsplash.com/photo-1528722828814-77b9b83aafb2?w=120&auto=format&fit=crop&q=80',
            'jasmine' => 'https://images.unsplash.com/photo-1592150621744-aca64f48394a?w=120&auto=format&fit=crop&q=80',
            'iris' => 'https://images.unsplash.com/photo-1526047932273-341f2a7631f9?w=120&auto=format&fit=crop&q=80',
            'tea' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?w=120&auto=format&fit=crop&q=80',
            'matcha' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=120&auto=format&fit=crop&q=80',
            'salt' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=120&auto=format&fit=crop&q=80',
            'marine' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=120&auto=format&fit=crop&q=80',
            'coconut' => 'https://images.unsplash.com/photo-1544376798-89aa6b82c6cd?w=120&auto=format&fit=crop&q=80',
            'plum' => 'https://images.unsplash.com/photo-1595152772835-219674b2a8a6?w=120&auto=format&fit=crop&q=80',
            'ebony' => 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?w=120&auto=format&fit=crop&q=80',
            'pepper' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=120&auto=format&fit=crop&q=80',
            'ginger' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=120&auto=format&fit=crop&q=80',
            'incense' => 'https://images.unsplash.com/photo-1517487881594-2787fef5ebf7?w=120&auto=format&fit=crop&q=80',
            'myrrh' => 'https://images.unsplash.com/photo-1517487881594-2787fef5ebf7?w=120&auto=format&fit=crop&q=80',
            'rum' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?w=120&auto=format&fit=crop&q=80',
            'whiskey' => 'https://images.unsplash.com/photo-1527061011665-3652c757a4d4?w=120&auto=format&fit=crop&q=80',
            'cognac' => 'https://images.unsplash.com/photo-1527061011665-3652c757a4d4?w=120&auto=format&fit=crop&q=80',
            'oak' => 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?w=120&auto=format&fit=crop&q=80',
            'wood' => 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?w=120&auto=format&fit=crop&q=80',
            'tonka' => 'https://images.unsplash.com/photo-1508061253366-f7da158b6d46?w=120&auto=format&fit=crop&q=80',
            'praline' => 'https://images.unsplash.com/photo-1582293041079-7814c2f12063?w=120&auto=format&fit=crop&q=80',
            'smoke' => 'https://images.unsplash.com/photo-1517487881594-2787fef5ebf7?w=120&auto=format&fit=crop&q=80',
            'musk' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=120&auto=format&fit=crop&q=80',
            'ambergris' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=120&auto=format&fit=crop&q=80',
            'patchouli' => 'https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?w=120&auto=format&fit=crop&q=80',
            'mint' => 'https://images.unsplash.com/photo-1628556270448-4d4e4148e1b1?w=120&auto=format&fit=crop&q=80',
            'fig' => 'https://images.unsplash.com/photo-1595152772835-219674b2a8a6?w=120&auto=format&fit=crop&q=80',
            'cotton' => 'https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=120&auto=format&fit=crop&q=80',
            'saffron' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=120&auto=format&fit=crop&q=80',
        ];

        foreach ($images as $keyword => $url) {
            if (str_contains($n, $keyword)) {
                return $url;
            }
        }

        return 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=120&auto=format&fit=crop&q=80';
    }

    /**
     * Complete Fragrantica Main Accords catalog with authentic colors & text contrast.
     */
    public static function getAccordDefinitions(): array
    {
        return [
            'citrus' => [
                'color' => '#F9FF52',
                'text' => '#000000',
                'keywords' => ['citrus', 'lemon', 'bergamot', 'mandarin', 'grapefruit', 'orange', 'lime', 'yuzu', 'tangerine', 'blood orange', 'clementine', 'citron', 'limoncello', 'calamansi', 'neroli'],
            ],
            'white floral' => [
                'color' => '#EDF2FB',
                'text' => '#000000',
                'keywords' => ['white floral', 'white flowers', 'jasmine', 'tuberose', 'orange blossom', 'orange flower', 'gardenia', 'lily of the valley', 'lily-of-the-valley', 'lily', 'magnolia', 'frangipani', 'tiare', 'sambac', 'fleur d\'oranger'],
            ],
            'floral' => [
                'color' => '#FF5F8D',
                'text' => '#ffffff',
                'keywords' => ['floral', 'flowers', 'rose', 'damask rose', 'peony', 'geranium', 'violet', 'freesia', 'orchid', 'carnation', 'hibiscus', 'heliotrope', 'lilac', 'lotus', 'marigold', 'chamomile', 'osmanthus', 'floral notes'],
            ],
            'rose' => [
                'color' => '#FE0168',
                'text' => '#ffffff',
                'keywords' => ['rose', 'damask rose', 'tea rose', 'turkish rose', 'bulgarian rose', 'taif rose', 'rose de mai'],
            ],
            'yellow floral' => [
                'color' => '#f9ca24',
                'text' => '#000000',
                'keywords' => ['yellow floral', 'ylang-ylang', 'ylang', 'mimosa', 'narcisus', 'narcissus', 'solar florals', 'solar notes'],
            ],
            'sweet' => [
                'color' => '#EE363B',
                'text' => '#ffffff',
                'keywords' => ['sweet', 'sugar', 'brown sugar', 'marshmallow', 'caramel', 'toffee', 'praline', 'cotton candy', 'tonka', 'tonka bean', 'dulce de leche', 'syrup'],
            ],
            'vanilla' => [
                'color' => '#FFFEC0',
                'text' => '#000000',
                'keywords' => ['vanilla', 'vanila', 'bourbon vanilla', 'madagascar vanilla', 'vanilla pod', 'vanilla absolute', 'vanilla caviar'],
            ],
            'woody' => [
                'color' => '#774414',
                'text' => '#ffffff',
                'keywords' => ['woody', 'wood', 'woody notes', 'cedar', 'cedarwood', 'sandalwood', 'guaiac', 'guaiac wood', 'oak', 'hinoki', 'teak', 'teak wood', 'driftwood', 'ebony', 'cashmeran', 'cashmere wood', 'blonde woods', 'cypress', 'rosewood', 'birch'],
            ],
            'warm spicy' => [
                'color' => '#CC3300',
                'text' => '#ffffff',
                'keywords' => ['warm spicy', 'cinnamon', 'nutmeg', 'cardamom', 'clove', 'cloves', 'allspice', 'saffron', 'warm spice', 'spicy notes', 'star anise', 'anise'],
            ],
            'fresh spicy' => [
                'color' => '#83C928',
                'text' => '#000000',
                'keywords' => ['fresh spicy', 'pink pepper', 'black pepper', 'pepper', 'ginger', 'mint', 'spearmint', 'peppermint', 'coriander', 'pink peppercorn'],
            ],
            'amber' => [
                'color' => '#BC4D10',
                'text' => '#ffffff',
                'keywords' => ['amber', 'amber resin', 'amberwood', 'ambroxan', 'ambergris', 'benzoin', 'labdanum', 'cistus', 'golden amber'],
            ],
            'aromatic' => [
                'color' => '#37A089',
                'text' => '#000000',
                'keywords' => ['aromatic', 'lavender', 'sage', 'clary sage', 'rosemary', 'basil', 'thyme', 'eucalyptus', 'artemisia', 'tarragon', 'juniper', 'myrtle'],
            ],
            'animalic' => [
                'color' => '#8E4B13',
                'text' => '#ffffff',
                'keywords' => ['castoreum', 'civet', 'leather', 'suede', 'leather accord', 'leather notes', 'suede notes', 'animalic notes'],
            ],
            'marine' => [
                'color' => '#0E529B',
                'text' => '#ffffff',
                'keywords' => ['marine', 'sea', 'sea salt', 'aquatic', 'aquatic notes', 'ocean', 'water', 'calone', 'seaweed', 'sea notes', 'driftwood', 'marine accord'],
            ],
            'terpenic' => [
                'color' => '#F6AF09',
                'text' => '#000000',
                'keywords' => ['terpenic', 'pine', 'fir', 'spruce', 'cedar', 'cypress', 'juniper', 'fir needle', 'pine needle', 'balsam fir', 'balsam pine', 'balsamic fir', 'balsamic pine', 'pine accord', 'pine notes', 'fir accord', 'fir notes', 'balsam accord', 'balsam notes', 'forest floor', 'forest', 'woods', 'woody notes', 'green notes'],
            ],
            'aquatic' => [
                'color' => '#00a8ff',
                'text' => '#000000',
                'keywords' => ['aquatic', 'marine', 'aquatic notes', 'sea notes', 'water notes', 'ocean', 'sea breeze', 'water'],
            ],
            'oceanic' => [
                'color' => '#005f87',
                'text' => '#ffffff',
                'keywords' => ['oceanic', 'marine', 'aquatic notes', 'sea notes', 'water notes', 'ocean', 'sea breeze', 'water'],
            ],
            'salty' => [
                'color' => '#E9FFF9',
                'text' => '#000000',
                'keywords' => ['salty', 'sea salt', 'sea salt accord', 'sea salt notes', 'marine salt', 'salt'],
            ],
            'musky' => [
                'color' => '#E7D8EA',
                'text' => '#000000',
                'keywords' => ['musky', 'musk', 'white musk', 'clean musk', 'cashmeran', 'ambrette', 'skin musk'],
            ],
            'fruity' => [
                'color' => '#FC4B29',
                'text' => '#000000',
                'keywords' => ['fruity', 'fruit', 'apple', 'green apple', 'red apple', 'mango', 'peach', 'cherry', 'pineapple', 'plum', 'blackcurrant', 'cassis', 'berries', 'raspberry', 'strawberry', 'pear', 'lychee', 'litchi', 'banana', 'apricot', 'fig', 'passionfruit', 'melon'],
            ],
            'powdery' => [
                'color' => '#EEDDCC',
                'text' => '#000000',
                'keywords' => ['powdery', 'iris', 'orris', 'violet', 'bedak', 'cotton', 'heliotrope', 'talc'],
            ],
            'soft spicy' => [
                'color' => '#E27752',
                'text' => '#000000',
                'keywords' => ['soft spicy', 'soft spices', 'light spices', 'subtle spices', 'delicate spices', 'gentle spices', 'warm spices', 'warming spices', 'gentle warmth', 'delicate warmth', 'warm notes'],
            ],
            'green' => [
                'color' => '#0E8C1D',
                'text' => '#ffffff',
                'keywords' => ['green', 'tea', 'white tea', 'green tea', 'yerba mate', 'mate', 'violet leaf', 'fig leaf', 'galbanum', 'bamboo', 'ivy', 'grass', 'fern', 'petitgrain', 'bamboo grass'],
            ],
            'leather' => [
                'color' => '#78483A',
                'text' => '#ffffff',
                'keywords' => ['leather', 'suede', 'leather accord', 'tuscan leather', 'birch tar', 'cuir'],
            ],
            'smoky' => [
                'color' => '#827487',
                'text' => '#ffffff',
                'keywords' => ['smoky', 'smoke', 'incense', 'frankincense', 'asap', 'dupa', 'burning wood', 'ash'],
            ],
            'oud' => [
                'color' => '#544136',
                'text' => '#ffffff',
                'keywords' => ['oud', 'agarwood', 'gaharu', 'cambodian oud', 'oud wood'],
            ],
            'rum' => [
                'color' => '#AC2005',
                'text' => '#ffffff',
                'keywords' => ['rum', 'cognac', 'bourbon', 'whiskey', 'liqueur', 'brandy', 'wine', 'champagne', 'oak cask', 'barrel', 'cocktail', 'amaretto'],
            ],
            'violet' => [
                'color' => '#9C1DFF',
                'text' => '#ffffff',
                'keywords' => ['violet', 'violet leaf', 'violet flower'],
            ],
            'whiskey' => [
                'color' => '#E39C54',
                'text' => '#ffffff',
                'keywords' => ['whiskey', 'cognac', 'rum', 'bourbon', 'liqueur', 'brandy', 'wine', 'champagne', 'oak cask', 'barrel', 'cocktail', 'amaretto'],
            ],
            'cognac' => [
                'color' => '#E39C54',
                'text' => '#ffffff',
                'keywords' => ['cognac', 'whiskey', 'rum', 'bourbon', 'liqueur', 'brandy', 'wine', 'champagne', 'oak cask', 'barrel', 'cocktail', 'amaretto'],
            ],
            'tobacco' => [
                'color' => '#AD7727',
                'text' => '#ffffff',
                'keywords' => ['tobacco', 'tobacco leaf', 'blonde tobacco', 'cigar', 'pipe tobacco', 'tobacco blossom'],
            ],
            'coffee' => [
                'color' => '#503B1D',
                'text' => '#ffffff',
                'keywords' => ['coffee', 'espresso', 'cacao', 'roasted coffee', 'coffee beans', 'mocha'],
            ],
            'caramel' => [
                'color' => '#DDA356',
                'text' => '#000000',
                'keywords' => ['caramel', 'toffee', 'salted caramel', 'burnt sugar', 'butterscotch'],
            ],
            'gourmand' => [
                'color' => '#F0CB7A',
                'text' => '#000000',
                'keywords' => ['gourmand', 'gourmand notes', 'sweets', 'candy', 'cotton candy', 'marshmallow', 'lolly'],
            ],
            'honey' => [
                'color' => '#FAA907',
                'text' => '#000000',
                'keywords' => ['honey', 'honeycomb', 'nektar', 'nectar', 'beeswax'],
            ],
            'cacao' => [
                'color' => '#9A3A0D',
                'text' => '#ffffff',
                'keywords' => ['cacao', 'cocoa', 'chocolate', 'dark chocolate', 'truffle'],
            ],
            'nutty' => [
                'color' => '#B4955F',
                'text' => '#000000 ',
                'keywords' => ['nutty', 'hazelnut', 'almond', 'walnut', 'pistachio', 'kacang', 'chestnut', 'praline', 'bitter almond'],
            ],
            'almond' => [
                'color' => '#F1E3C5',
                'text' => '#000000 ',
                'keywords' => ['almond', 'bitter almond'],
            ],
            'earthy' => [
                'color' => '#544838',
                'text' => '#ffffff',
                'keywords' => ['earthy', 'earth', 'soil', 'moss', 'oakmoss', 'truffle', 'damp', 'patchouli', 'vetiver'],
            ],
            'patchouli' => [
                'color' => '#63652E',
                'text' => '#ffffff',
                'keywords' => ['patchouli', 'indonesian patchouli'],
            ],
            'balsamic' => [
                'color' => '#AD8359',
                'text' => '#000000',
                'keywords' => ['balsamic', 'balsam', 'benzoin', 'myrrh', 'elemi', 'labdanum', 'styrax', 'peru balsam', 'resins', 'amber resin'],
            ],
            'ozonic' => [
                'color' => '#C9FDFB',
                'text' => '#000000',
                'keywords' => ['ozonic', 'ozone', 'solar ozone', 'airy notes', 'fresh air'],
            ],
            'lactonic' => [
                'color' => '#FBF9F2',
                'text' => '#000000',
                'keywords' => ['lactonic', 'milk', 'coconut', 'coconut water', 'cream', 'whipped cream', 'condensed milk', 'creamy'],
            ],
            'coconut' => [
                'color' => '#F1E8D4',
                'text' => '#000000',
                'keywords' => ['coconut', 'coconut water', 'coconut milk', 'coconut cream', 'coconut oil'],
            ],
            'soapy' => [
                'color' => '#E3F6FC',
                'text' => '#000000',
                'keywords' => ['soapy', 'soap', 'soap bubbles', 'clean laundry', 'clean linen'],
            ],
            'aldehydic' => [
                'color' => '#D8E9F6',
                'text' => '#000000',
                'keywords' => ['aldehydic', 'aldehydes', 'sparkling', 'effervescent'],
            ],
            'mossy' => [
                'color' => '#5B6B32',
                'text' => '#ffffff',
                'keywords' => ['mossy', 'oakmoss', 'tree moss', 'forest floor'],
            ],
            'herbal' => [
                'color' => '#55efc4',
                'text' => '#000000',
                'keywords' => ['herbal', 'thyme', 'basil', 'oregano', 'artemisia', 'chamomile', 'angelica'],
            ],
            'cinnamon' => [
                'color' => '#D2691E',
                'text' => '#ffffff',
                'keywords' => ['cinnamon', 'cannelle'],
            ],
            'tropical' => [
                'color' => '#F6AF09',
                'text' => '#000000',
                'keywords' => ['tropical', 'coconut', 'mango', 'pineapple', 'passionfruit', 'tiare'],
            ],
            'fresh' => [
                'color' => '#9BE5ED',
                'text' => '#000000',
                'keywords' => ['fresh', 'crisp', 'clean', 'refreshing'],
            ],
            'sandalwood' => [
                'color' => '#a07855',
                'text' => '#ffffff',
                'keywords' => ['sandalwood', 'mysore sandalwood'],
            ],
            'lavender' => [
                'color' => '#9B7DB8',
                'text' => '#000000',
                'keywords' => ['lavender', 'french lavender'],
            ],
            'iris' => [
                'color' => '#B7A7D7',
                'text' => '#ffffff',
                'keywords' => ['iris', 'orris', 'florentine iris'],
            ],
            'tuberose' => [
                'color' => '#dfe6e9',
                'text' => '#000000',
                'keywords' => ['tuberose', 'indian tuberose'],
            ],
            'suede' => [
                'color' => '#83675a',
                'text' => '#ffffff',
                'keywords' => ['suede', 'white suede'],
            ],
            'clean' => [
                'color' => '#d1ccc0',
                'text' => '#000000',
                'keywords' => ['clean', 'laundry', 'cotton', 'clean musk'],
            ],
            'mineral' => [
                'color' => '#71BBBF',
                'text' => '#000000',
                'keywords' => ['mineral', 'stone', 'beach', 'ocean', 'sea', 'wet stone', 'rain'],
            ],
        ];
    }

    /**
     * Compute Main Accords like Fragrantica horizontal bar chart.
     */
    public static function getAccords(Perfume $perfume): array
    {
        $defs = self::getAccordDefinitions();
        $defaultWidths = [100, 86, 74, 63, 53, 44, 36, 32, 28, 25];

        // 1. If explicit authentic main_accords is set, use it directly
        if (! empty($perfume->main_accords)) {
            $raw = $perfume->main_accords;
            $items = [];
            if (is_array($raw)) {
                $items = $raw;
            } elseif (is_string($raw) && (str_starts_with(trim($raw), '[') || str_starts_with(trim($raw), '{'))) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $items = $decoded;
                }
            }
            if (empty($items) && is_string($raw)) {
                $items = preg_split('/[,•|\n]+/', $raw);
            }

            $items = array_values(array_filter(array_map('trim', $items)));
            if (! empty($items)) {
                $result = [];
                foreach ($items as $idx => $name) {
                    $lowerName = strtolower($name);
                    $def = $defs[$lowerName] ?? null;

                    // Fallback lookup by matching keywords
                    if (! $def) {
                        foreach ($defs as $k => $d) {
                            if (str_contains($lowerName, $k) || in_array($lowerName, $d['keywords'], true)) {
                                $def = $d;
                                break;
                            }
                        }
                    }

                    $width = $defaultWidths[$idx] ?? max(100 - ($idx * 11), 30);
                    $result[] = [
                        'name' => $lowerName,
                        'width' => max($width, 35),
                        'color' => $def['color'] ?? '#795548',
                        'textColor' => $def['text'] ?? '#ffffff',
                    ];
                }

                return $result;
            }
        }

        // 2. Dynamic olfactory computation from notes & categories
        $top = strtolower((string) $perfume->top_notes);
        $heart = strtolower((string) $perfume->heart_notes);
        $base = strtolower((string) $perfume->base_notes);
        $cat = strtolower((string) $perfume->category);
        $desc = strtolower((string) $perfume->description);

        // Pre-detect white floral multi-word phrases to avoid false "citrus" hits on orange blossom
        $hasOrangeBlossom = str_contains($top, 'orange blossom') || str_contains($heart, 'orange blossom') || str_contains($base, 'orange blossom');
        if ($hasOrangeBlossom) {
            $top = str_replace('orange blossom', 'neroli flower', $top);
            $heart = str_replace('orange blossom', 'neroli flower', $heart);
            $base = str_replace('orange blossom', 'neroli flower', $base);
        }

        $scores = [];

        foreach ($defs as $key => $data) {
            $score = 0;
            foreach ($data['keywords'] as $kw) {
                // Heart notes carry strongest accord identity
                if (str_contains($heart, $kw)) {
                    $score += 35;
                }
                // Top notes
                if (str_contains($top, $kw)) {
                    $score += 25;
                }
                // Base notes
                if (str_contains($base, $kw)) {
                    $score += 25;
                }
                // Description & Category reinforcement
                if (str_contains($cat, $kw)) {
                    $score += 15;
                }
                if (str_contains($desc, $kw)) {
                    $score += 10;
                }
            }

            if ($score > 0) {
                $scores[$key] = min($score, 120);
            }
        }

        if ($hasOrangeBlossom) {
            $scores['white floral'] = max($scores['white floral'] ?? 0, 80);
        }

        // If very few matches, infer from category instead of arbitrary woody/amber injection
        if (count($scores) < 2) {
            if (str_contains($cat, 'fresh') || str_contains($cat, 'summer')) {
                $scores['citrus'] = 75;
                $scores['aquatic'] = 60;
                $scores['aromatic'] = 45;
            } elseif (str_contains($cat, 'gourmand')) {
                $scores['sweet'] = 80;
                $scores['vanilla'] = 70;
                $scores['warm spicy'] = 55;
            } elseif (str_contains($cat, 'date') || str_contains($cat, 'evening')) {
                $scores['warm spicy'] = 75;
                $scores['amber'] = 65;
                $scores['sweet'] = 50;
            } elseif (str_contains($cat, 'clean') || str_contains($cat, 'office')) {
                $scores['clean'] = 75;
                $scores['musky'] = 65;
                $scores['fresh'] = 50;
            }
        }

        arsort($scores);
        $topAccords = array_slice($scores, 0, 7, true);

        if (empty($topAccords)) {
            return [];
        }

        $max = max($topAccords);
        $result = [];
        foreach ($topAccords as $name => $val) {
            $width = round(($val / $max) * 100);
            $result[] = [
                'name' => $name,
                'width' => max($width, 35),
                'color' => $defs[$name]['color'] ?? '#795548',
                'textColor' => $defs[$name]['text'] ?? '#ffffff',
            ];
        }

        return $result;
    }

    /**
     * Compute Fragrantica-style Love/Like/Ok/Dislike/Hate community reaction ratings.
     */
    public static function getEmotions(Perfume $perfume): array
    {
        $rating = $perfume->rating ?: 4.5;
        $base = (int) ($perfume->id * 17 + 85);

        $love = round($base * ($rating / 5.0) * 1.4);
        $like = round($base * 0.45);
        $ok = round($base * 0.15);
        $dislike = round($base * 0.06);
        $hate = round($base * 0.03);

        $total = $love + $like + $ok + $dislike + $hate;

        return [
            'total' => $total,
            'love' => ['count' => $love, 'pct' => round(($love / $total) * 100)],
            'like' => ['count' => $like, 'pct' => round(($like / $total) * 100)],
            'ok' => ['count' => $ok, 'pct' => round(($ok / $total) * 100)],
            'dislike' => ['count' => $dislike, 'pct' => round(($dislike / $total) * 100)],
            'hate' => ['count' => $hate, 'pct' => round(($hate / $total) * 100)],
        ];
    }

    /**
     * Compute Seasonality and Day/Night votes like Fragrantica.
     */
    public static function getSeasonality(Perfume $perfume): array
    {
        $season = strtolower($perfume->season ?? '');
        $category = strtolower(is_array($perfume->category) ? implode(' ', $perfume->category) : ($perfume->category ?? ''));
        $notes = strtolower(($perfume->top_notes ?? '').' '.($perfume->heart_notes ?? '').' '.($perfume->base_notes ?? ''));
        $accords = strtolower($perfume->main_accords ?? '');
        $all = "$season $category $notes $accords";

        // Deteksi musim botol
        $isPanasTerik = str_contains($season, 'panas terik') || str_contains($season, 'summer') || str_contains($season, 'panas');
        $isCerah = str_contains($season, 'cerah') || str_contains($season, 'spring');
        $isDingin = str_contains($season, 'dingin') || str_contains($season, 'winter');
        $isHujan = str_contains($season, 'hujan') || str_contains($season, 'autumn') || str_contains($season, 'fall');

        $isAllSeason = str_contains($season, 'all') || str_contains($season, 'sepanjang') || (! $isPanasTerik && ! $isCerah && ! $isDingin && ! $isHujan);

        if ($isAllSeason) {
            $panasTerik = 75;
            $cerah = 85;
            $dingin = 75;
            $hujan = 75;
            $day = 85;
            $night = 80;
        } elseif ($isDingin || $isHujan) {
            // Musim Dingin / Hujan: otomatis sangat cocok untuk cuaca dingin, hujan, dan malam hari (night)
            $panasTerik = 20;
            $cerah = 25;
            $dingin = 90;
            $hujan = 90;

            // Waktu Penggunaan: Otomatis sangat cocok untuk malam hari!
            $night = (str_contains($category, 'evening') || str_contains($category, 'date') || str_contains($all, 'leather') || str_contains($all, 'vanilla') || str_contains($all, 'boozy') || str_contains($all, 'amber')) ? 95 : 90;
            $day = (str_contains($category, 'daily') || str_contains($category, 'fresh')) ? 45 : 30;
        } elseif ($isPanasTerik || $isCerah) {
            // Musim Panas Terik / Cerah: otomatis cocok untuk siang hari
            $panasTerik = 90;
            $cerah = 90;
            $dingin = 20;
            $hujan = 20;

            $day = 90;
            $night = (str_contains($category, 'evening') || str_contains($category, 'date')) ? 60 : 35;
        } else {
            $panasTerik = 50;
            $cerah = 50;
            $dingin = 50;
            $hujan = 50;
            $day = 50;
            $night = 50;
        }

        return [
            'panas_terik' => $panasTerik,
            'cerah' => $cerah,
            'dingin' => $dingin,
            'hujan' => $hujan,
            'day' => $day,
            'night' => $night,
        ];
    }
}
