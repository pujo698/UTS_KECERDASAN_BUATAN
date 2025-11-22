<?php

function tip_low_membership(float $y): float {
    if ($y >= 0 && $y <= 10) {
        return (10 - $y) / 10;
    }
    return 0.0;
}

function tip_high_membership(float $y): float {
    if ($y >= 10 && $y <= 20) {
        return ($y - 10) / 10;
    }
    return 0.0;
}


function quality_bad_poor_membership(float $x): float {
    if ($x >= 0 && $x <= 5) {
        return (5 - $x) / 5;
    }
    return 0.0;
}

function quality_good_excellent_membership(float $x): float {
    if ($x >= 5 && $x <= 10) {
        return ($x - 5) / 5;
    }
    return 0.0;
}


function calculate_tip(float $foodQuality, float $serviceQuality): float {
    $mu_food_bad = quality_bad_poor_membership($foodQuality);
    $mu_food_good = quality_good_excellent_membership($foodQuality);
    $mu_service_poor = quality_bad_poor_membership($serviceQuality);
    $mu_service_excellent = quality_good_excellent_membership($serviceQuality);

    $alpha1 = max($mu_service_poor, $mu_food_bad);
    
    $alpha2 = min($mu_service_excellent, $mu_food_good);

    $resolution = 1000;
    $tip_min = 0.0;
    $tip_max = 20.0;
    $step = ($tip_max - $tip_min) / $resolution;

    $numerator = 0.0;
    $denominator = 0.0;

    for ($i = 0; $i <= $resolution; $i++) {
        $y = $tip_min + $i * $step;
        
        $mu_low_prime = min($alpha1, tip_low_membership($y));
        $mu_high_prime = min($alpha2, tip_high_membership($y));
        
        $mu_tip = max($mu_low_prime, $mu_high_prime);

        $numerator += $y * $mu_tip;
        $denominator += $mu_tip;
    }

    return ($denominator != 0) ? ($numerator / $denominator) : 0.0;
}