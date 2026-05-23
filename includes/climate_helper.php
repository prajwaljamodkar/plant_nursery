<?php
/**
 * Flora Heaven - Climate & Botanical Recommendations Helper
 * Provides scientific state-to-climate mapping, weather metadata,
 * and helper functions for recommending appropriate plants.
 */

class ClimateHelper {
    // 1. Full mapping of all 28 Indian States & 8 Union Territories
    private static $state_mapping = [
        // Himalayan (Cold / Cool Temperate)
        'Jammu and Kashmir' => 'Himalayan',
        'Himachal Pradesh' => 'Himalayan',
        'Uttarakhand' => 'Himalayan',
        'Sikkim' => 'Himalayan',
        'Arunachal Pradesh' => 'Himalayan',
        'Ladakh' => 'Himalayan',

        // Arid (Desert / Dry & Hot Semi-Arid)
        'Rajasthan' => 'Arid',
        'Gujarat' => 'Arid',
        'Haryana' => 'Arid',
        'Punjab' => 'Arid',

        // Tropical-Wet (Coastal / High Humidity / Rainy)
        'Maharashtra' => 'Tropical-Wet',
        'Goa' => 'Tropical-Wet',
        'Karnataka' => 'Tropical-Wet',
        'Kerala' => 'Tropical-Wet',
        'Tamil Nadu' => 'Tropical-Wet',
        'Andhra Pradesh' => 'Tropical-Wet',
        'Odisha' => 'Tropical-Wet',
        'West Bengal' => 'Tropical-Wet',
        'Puducherry' => 'Tropical-Wet',
        'Andaman and Nicobar Islands' => 'Tropical-Wet',
        'Lakshadweep' => 'Tropical-Wet',

        // Subtropical-Plains (Central Plains / High Seasonal Range)
        'Madhya Pradesh' => 'Subtropical-Plains',
        'Uttar Pradesh' => 'Subtropical-Plains',
        'Bihar' => 'Subtropical-Plains',
        'Jharkhand' => 'Subtropical-Plains',
        'Chhattisgarh' => 'Subtropical-Plains',
        'Telangana' => 'Subtropical-Plains',
        'Delhi' => 'Subtropical-Plains',
        'Assam' => 'Subtropical-Plains',
        'Meghalaya' => 'Subtropical-Plains',
        'Manipur' => 'Subtropical-Plains',
        'Mizoram' => 'Subtropical-Plains',
        'Nagaland' => 'Subtropical-Plains',
        'Tripura' => 'Subtropical-Plains',
        'Chandigarh' => 'Subtropical-Plains',
        'Dadra and Nagar Haveli and Daman and Diu' => 'Subtropical-Plains'
    ];

    // 2. Metadata for each climate zone for display formatting
    private static $climate_metadata = [
        'Himalayan' => [
            'name' => 'Himalayan Temperate',
            'temp' => '12°C - 22°C',
            'weather' => 'Cool Breezes & Mountain Air',
            'icon' => 'ac_unit', // Snow/cold icon
            'bg_class' => 'bg-blue-50 text-blue-800 border-blue-200/50',
            'badge_class' => 'bg-blue-100 text-blue-800',
            'text_color' => 'text-blue-600',
            'desc' => 'Temperate mountain flora thriving in cool temperatures and well-drained soils. Needs moderate sun and protection from extreme noon heat.'
        ],
        'Arid' => [
            'name' => 'Arid & Dry Desert',
            'temp' => '32°C - 45°C',
            'weather' => 'Dry Heat & Low Humidity',
            'icon' => 'cactus', // Custom or sunny/desert icon
            'bg_class' => 'bg-amber-50 text-amber-800 border-amber-200/50',
            'badge_class' => 'bg-amber-100 text-amber-800',
            'text_color' => 'text-amber-600',
            'desc' => 'Drought-tolerant plants that store water in leaves or stems. Highly resilient cacti and succulents that thrive in direct sunlight and minimal watering.'
        ],
        'Tropical-Wet' => [
            'name' => 'Tropical Wet & Coastal',
            'temp' => '28°C - 35°C',
            'weather' => 'Warm Sunshine & High Humidity',
            'icon' => 'water_drop', // Water/humidity icon
            'bg_class' => 'bg-emerald-50 text-emerald-800 border-emerald-200/50',
            'badge_class' => 'bg-emerald-100 text-emerald-800',
            'text_color' => 'text-emerald-600',
            'desc' => 'Lush foliage and exotic fruits thriving in warm, damp coastal conditions. Prefers moist, nutrient-rich soil and high atmospheric humidity.'
        ],
        'Subtropical-Plains' => [
            'name' => 'Subtropical Plains',
            'temp' => '20°C - 38°C',
            'weather' => 'Moderate Sun & Seasonal Rain',
            'icon' => 'grass', // Leaf/grass icon
            'bg_class' => 'bg-teal-50 text-teal-800 border-teal-200/50',
            'badge_class' => 'bg-teal-100 text-teal-800',
            'text_color' => 'text-teal-600',
            'desc' => 'Versatile plants that adapt well to seasonal variation, from dry hot summers to cool winters. Includes traditional flowers and medicinal herbs.'
        ]
    ];

    /**
     * Get the climate zone identifier for a given state
     */
    public static function getClimateZone($state) {
        if (empty($state)) {
            return 'Tropical-Wet'; // Default fallback
        }
        
        // Match state name (case-insensitive check)
        foreach (self::$state_mapping as $sName => $zone) {
            if (strcasecmp(trim($sName), trim($state)) === 0) {
                return $zone;
            }
        }
        return 'Tropical-Wet'; // Fallback
    }

    /**
     * Get climate metadata for a given zone
     */
    public static function getClimateMetadata($zone) {
        return self::$climate_metadata[$zone] ?? self::$climate_metadata['Tropical-Wet'];
    }

    /**
     * Get all states and union territories sorted alphabetically
     */
    public static function getAllStates() {
        $states = array_keys(self::$state_mapping);
        sort($states);
        return $states;
    }
}
