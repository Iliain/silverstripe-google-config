<?php

namespace Iliain\GoogleConfig\Fields;

use RuntimeException;
use SilverStripe\Core\Environment;
use SilverStripe\View\Requirements;
use SilverStripe\Forms\DatalessField;
use SilverStripe\ORM\FieldType\DBHTMLText;

class GoogleMapField extends DatalessField
{
    /**
     * The type of map to be displayed
     * @var string
     */
    protected $mapType; 

    /**
     * An array of URL parameters to be appended to the Google Maps API URL
     * @var array
     */
    protected $urlParams;

    const TYPE_DEFAULT = 'default';

    const TYPE_PLACES = 'places';

    /**
     * @param string $name
     * @param string $mapType
     * @param array $urlParams
     */
    public function __construct($name, $mapType = null, $urlParams = [])
    {
        $this->setMapType($mapType);
        $this->setUrlParams($urlParams);

        parent::__construct($name);
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setMapType($mapType): static
    {
        if ($mapType) {
            $this->mapType = $mapType;
        } else {
            $this->mapType = self::TYPE_DEFAULT;
        }

        return $this;
    }

    /**
     * @return string
     */
    public function getMapType(): string
    {
        return $this->mapType;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setUrlParams($urlParams): static
    {
        $urlParams['loading'] = 'async';
        $urlParams['callback'] = 'initMap';
        $urlParams['v'] = 'weekly';

        if ($this->getMapType() === self::TYPE_PLACES) {
            $urlParams['libraries'] = 'places,marker';
        }

        $this->urlParams = $urlParams;

        return $this;
    }

    /**
     * @return array
     */
    public function getUrlParams(): array
    {
        return $this->urlParams;
    }

    public function Field($properties = []): DBHTMLText
    {
        Requirements::css('iliain/silverstripe-google-config: client/css/map-field.css');

        switch ($this->getMapType()) {
            case self::TYPE_PLACES:
                Requirements::javascript('iliain/silverstripe-google-config: client/javascript/places-map.js', ['defer' => true]);
                break;
            default:
                Requirements::javascript('iliain/silverstripe-google-config: client/javascript/default-map.js', ['defer' => true]);
                break;
        }

        Requirements::javascript($this->getMapURL(), ['async' => true, 'defer' => true]);

        $properties['MapType'] = $this->getMapType();

        // Get the place ID from object loading this field
        $record = $this->getForm()?->getRecord();
        $properties['PlaceID'] = $record ? $record->PlaceID : null;

        return parent::Field($properties);
    }

    /**
     * Returns the URL for the Google Maps API with relevant parameters
     * @return string
     */
    public function getMapURL(): string
    {
        if (!Environment::getEnv('GOOGLE_MAPS_API_KEY')) {
            // PHP 8.4 deprecated passing E_USER_ERROR to trigger_error()/user_error().
            throw new RuntimeException('Google Maps API key is not set');
        }

        $url = 'https://maps.googleapis.com/maps/api/js?key=' . Environment::getEnv('GOOGLE_MAPS_API_KEY');

        if ($this->getUrlParams()) {
            $url .= '&' . http_build_query($this->getUrlParams());
        }

        return $url;
    }
}
