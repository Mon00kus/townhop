<?php

namespace App\Enums;

enum RideType: string
{
  case Standard = 'standard';
  case XL = 'xl';

  public function label(): string
  {
    return match ($this) {
      self::Standard => 'Standard',
      self::XL => 'XL'
    };
  }

  public function seats(): int
  {    
    return match ($this) {
      self::Standard => 4,
      self::XL => 6
    };
  }

  // Price in cents so we never round money with floats 
  public function baseFareCents(): int {
    return match($this) {
      self::Standard=>250,
      self::XL=>400
    };
  }

  public function perMileCents(): int {
    return match($this){
      self::Standard=>175,
      self::XL=>260
    };
  }
}