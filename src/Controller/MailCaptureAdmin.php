<?php

namespace Sunnysideup\MailCapture\Controller;

use Override;
use SilverStripe\Forms\GridField\GridFieldEditButton;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;
use SilverStripe\Admin\ModelAdmin;
use Sunnysideup\MailCapture\Form\ViewEmailButton;
use Sunnysideup\MailCapture\Model\CapturedEmail;

/**
 * Class \Sunnysideup\MailCapture\Controller\MailCaptureAdmin
 *
 */
class MailCaptureAdmin extends ModelAdmin
{
    private static $menu_title = 'Email Logs';

    private static $url_segment = 'emaillogs';

    private static $managed_models = [
        CapturedEmail::class,
    ];

    #[Override]
    protected function init()
    {
        parent::init();
        $this->showImportForm = false;
    }

    #[Override]
    public function getEditForm($id = null, $fields = null)
    {
        $form = parent::getEditForm($id, $fields);

        if ($this->modelClass == CapturedEmail::class) {
            $grid = $form->Fields()->dataFieldByName($this->sanitiseClassName($this->modelClass));
            if ($grid) {
                $grid->getConfig()->removeComponentsByType(GridFieldEditButton::class);
                $grid->getConfig()->removeComponentsByType(GridFieldDeleteAction::class);
                $grid->getConfig()->addComponent(new ViewEmailButton());
            }
        }

        return $form;
    }

}
