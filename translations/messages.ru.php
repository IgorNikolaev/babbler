<?php

declare(strict_types=1);

return [
    'enum' => [
        'weather_code' => [
            'ClearSky' => 'ясно',
            'MainlyClear' => 'мало облачно',
            'PartlyCloudy' => 'переменная облачность',
            'Overcast' => 'пасмурно',
            'Fog' => 'туман',
            'DepositingRimeFog' => 'туман, гололёд',
            'LightDrizzle' => 'небольшая морось',
            'ModerateDrizzle' => 'морось',
            'DenseDrizzle' => 'сильная морось',
            'LightFreezingDrizzle' => 'ледяная морось',
            'DenseFreezingDrizzle' => 'сильная ледяная морось',
            'SlightRain' => 'небольшой дождь',
            'ModerateRain' => 'дождь',
            'HeavyRain' => 'сильный дождь',
            'LightFreezingRain' => 'ледяной дождь',
            'HeavyFreezingRain' => 'сильный ледяной дождь',
            'SlightSnowfall' => 'небольшой снег',
            'ModerateSnowfall' => 'снег',
            'HeavySnowfall' => 'снегопад',
            'SnowGrains' => 'мелкий снег',
            'SlightRainShowers' => 'небольшой ливень',
            'ModerateRainShowers' => 'ливень',
            'ViolentRainShowers' => 'сильный ливень',
            'SlightSnowShowers' => 'кратковременный снег',
            'HeavySnowShowers' => 'метель',
            'Thunderstorm' => 'гроза',
            'ThunderstormWithSlightHail' => 'гроза с градом',
            'HeavyThunderstorm' => 'сильная гроза',
            'ThunderstormWithHeavyHail' => 'гроза с сильным градом',
        ],
    ],
    'provider' => [
        'time' => [
            'hours' => 'час | часа | часов',
            'minutes' => 'минута | минуты | минут',
        ],
        'weather' => [
            'current' => 'На улице %temperature%, %code%',
            'tomorrow' => [
                'equality' => [
                    'None' => 'Завтра %temperature%, %code%',
                    'Full' => 'Завтра также',
                    'Code' => 'Завтра %temperature%, тоже %code%',
                    'Temperature' => 'Завтра тоже %temperature%, %code%',
                ],
            ],
        ],
    ],
];
