<?php

declare(strict_types=1);

return [
    'enum' => [
        'weather_code' => [
            'ClearSky' => 'ясно',
            'MainlyClear' => 'преимущественно ясно',
            'PartlyCloudy' => 'мало облачно',
            'Overcast' => 'пасмурно',
            'Fog' => 'туман',
            'DepositingRimeFog' => 'туман, изморозь',
            'LightDrizzle' => 'небольшая морось',
            'ModerateDrizzle' => 'морось',
            'DenseDrizzle' => 'сильная морось',
            'LightFreezingDrizzle' => 'небольшая ледяная морось',
            'DenseFreezingDrizzle' => 'сильная ледяная морось',
            'SlightRain' => 'небольшой дождь',
            'ModerateRain' => 'дождь',
            'HeavyRain' => 'сильный дождь',
            'LightFreezingRain' => 'небольшой ледяной дождь',
            'HeavyFreezingRain' => 'сильный ледяной дождь',
            'SlightSnowfall' => 'небольшой снег',
            'ModerateSnowfall' => 'снег',
            'HeavySnowfall' => 'сильный снег',
            'SnowGrains' => 'небольшой снег',
            'SlightRainShowers' => 'небольшой ливень',
            'ModerateRainShowers' => 'ливень',
            'ViolentRainShowers' => 'сильный ливень',
            'SlightSnowShowers' => 'небольшой снегопад',
            'HeavySnowShowers' => 'сильный снегопад',
            'Thunderstorm' => 'гроза',
            'ThunderstormWithSlightHail' => 'гроза с градом',
            'HeavyThunderstorm' => 'сильная гроза',
            'ThunderstormWithHeavyHail' => 'гроза с сильным градом',
        ],
    ],
    'provider' => [
        'current_time' => [
            'hours' => 'час | часа | часов',
            'minutes' => 'минута | минуты | минут',
            'exactly' => 'ровно',
        ],
        'current_weather' => [
            'speech' => 'На улице %temperature%, %code%',
        ],
        'tomorrow_weather' => [
            'speech' => 'Завтра %temperature_max%, %code%',
        ],
    ],
];
