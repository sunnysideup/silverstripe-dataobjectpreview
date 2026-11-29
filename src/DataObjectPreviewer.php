<?php

namespace Heyday\DataObjectPreview;




/**
 * Class DataObjectPreviewer
 */
class DataObjectPreviewer
{
    /**
     * @param DataObjectPreviewInterface $record
     * @return string
     */
    public function preview(DataObjectPreviewInterface $record)
    {
        $content = $record->getPreviewHtml();
        return sprintf(
            '<div class="dataobjectpreview" data-srcdoc="%s"></div>',
            htmlspecialchars((string) $content, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        );
    }
}
