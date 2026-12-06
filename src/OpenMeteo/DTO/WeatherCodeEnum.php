<?php

declare(strict_types=1);

namespace App\OpenMeteo\DTO;

enum WeatherCodeEnum: int
{
    case ClearSky = 0;
    case MainlyClear = 1;
    case PartlyCloudy = 2;
    case Overcast = 3;
    case Fog = 45;
    case DepositingRimeFog = 48;
    case LightDrizzle = 51;
    case ModerateDrizzle = 53;
    case DenseDrizzle = 55;
    case LightFreezingDrizzle = 56;
    case DenseFreezingDrizzle = 57;
    case SlightRain = 61;
    case ModerateRain = 63;
    case HeavyRain = 65;
    case LightFreezingRain = 66;
    case HeavyFreezingRain = 67;
    case SlightSnowfall = 71;
    case ModerateSnowfall = 73;
    case HeavySnowfall = 75;
    case SnowGrains = 77;
    case SlightRainShowers = 80;
    case ModerateRainShowers = 81;
    case ViolentRainShowers = 82;
    case SlightSnowShowers = 85;
    case HeavySnowShowers = 86;
    case Thunderstorm = 95;
    case ThunderstormWithSlightHail = 96;
    case HeavyThunderstorm = 97;
    case ThunderstormWithHeavyHail = 99;

    public function getTitle(): string
    {
        return 'enum.weather_code.' . $this->name;
    }
}
