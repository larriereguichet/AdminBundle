<?php

declare(strict_types=1);

namespace LAG\AdminBundle\Entity;

use LAG\AdminBundle\Image\ImageInterface;

class Image implements ImageInterface
{
    use ImageTrait;
}
