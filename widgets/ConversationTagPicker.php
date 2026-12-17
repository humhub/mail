<?php

namespace humhub\modules\mail\widgets;

use humhub\modules\mail\helpers\Url;
use humhub\modules\mail\models\UserMessageTag;
use humhub\modules\mail\models\MessageTag;
use humhub\widgets\form\BasePicker;
use humhub\widgets\Icon;
use Yii;

class ConversationTagPicker extends BasePicker
{
    /**
     * Tabler icon name of a tag, the image of a picker item
     */
    public const ICON = 'star-filled';

    /**
     * @inheritDoc
     */
    public $defaultRoute = Url::ROUTE_SEARCH_TAG;

    /**
     * @inheritDoc
     */
    public $addOptions = true;

    /**
     * @inheritDoc
     */
    public $itemClass = MessageTag::class;

    public function init()
    {
        // The inbox filter loads its selection by the IDs of the request (PickerFilterInput)
        if (is_array($this->selection)) {
            $this->selection = $this->filterOwnTags($this->selection);
        }

        $this->defaultResults = MessageTag::findByUser(Yii::$app->user->id)->all();
    }

    /**
     * @inheritdoc
     */
    public function loadItems($selection = null)
    {
        return $this->filterOwnTags(parent::loadItems($selection));
    }

    /**
     * Leaves out the tags of other users, which the current user may not see
     */
    private function filterOwnTags(array $items): array
    {
        return array_values(array_filter(
            $items,
            fn($item) => !$item instanceof MessageTag || (int)$item->user_id === (int)Yii::$app->user->id,
        ));
    }

    /**
     * Used to retrieve the option text of a given $item.
     *
     * @param MessageTag $item selected item
     * @return string item option text
     */
    protected function getItemText($item)
    {
        return $item->name;
    }

    /**
     * Used to retrieve the option image url of a given $item.
     *
     * @param UserMessageTag $item selected item
     * @return string the Tabler icon name of a tag
     */
    protected function getItemImage($item)
    {
        return static::ICON;
    }

    public static function getIcon()
    {
        return Icon::get('star-filled')->asString();
    }
}
