<?php

namespace Iliain\GoogleConfig\Admin;

use Iliain\GoogleConfig\Models\GoogleConfig;
use SilverStripe\Admin\SingleRecordAdmin;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\View\Requirements;

/**
 * The "Google" section of the CMS.
 *
 * SilverStripe 6 provides SingleRecordAdmin, which does everything this class used to
 * hand-roll (building the edit form for the one record, creating it when missing, the
 * save action and the CMSTabSet template), so the edit form, save handler, breadcrumbs
 * and the three _Content/_EditForm/_SilverStripeNavigator templates are all gone.
 */
class GoogleLeftAndMain extends SingleRecordAdmin
{
    private static string $url_segment = 'google';

    private static string $url_rule = '/$Action/$ID/$OtherID';

    private static int $menu_priority = -1;

    private static string $menu_title = 'Google';

    private static string $menu_icon_class = 'font-icon-globe';

    private static string $model_class = GoogleConfig::class;

    private static array $required_permission_codes = [
        'CMS_ACCESS_GoogleConfig',
    ];

    public function init()
    {
        parent::init();

        if (class_exists(SiteTree::class)) {
            Requirements::javascript('silverstripe/cms: client/dist/js/bundle.js');
        }
    }
}
