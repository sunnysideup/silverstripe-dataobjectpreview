<?php

declare(strict_types=1);

namespace Heyday\DataObjectPreview;

/**
 * Class DataObjectPreviewInterface
 */
interface DataObjectPreviewInterface
{
    /**
     * @return string
     */
    public function getPreviewHtml();
}
