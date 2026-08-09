<?php

/**
 * @copyright   Copyright (C) 2019-2026 Jeffrey Bostoen
 * @license     https://www.gnu.org/licenses/gpl-3.0.en.html
 * @version     2025-01-1§ 16:03:00
 * @see         https://www.itophub.io/wiki/page?id=latest%3Aadvancedtopics%3Arest_json
 */
 
namespace JeffreyBostoen\iTopRestService;
 
use Exception;
use stdClass;

/**
 * Class RestException. 
 * This is meant for error codes returned by a successful iTop API call; that may however return an iTop error code.
 * This error class adds more details and extra functionality; such as built-in JSON output.
 */
class RestException extends Exception {

    /**
     * @var stdClass|null $oResponse The API response.
     */
    private ?stdClass $oResponse = null;
    
    /**
     * Construct method
     *
     * @param string $sMessage Short message that describes the error.
     * @param int $iCode Integer indicating an error. Defaults to 0.
     * @param Exception $oPreviousException Previous exception.
     * @param stdClass $oResponse This should be the REST/JSON API response.
     */
    public function __construct(string $sMessage, int $iCode = 0, ?Exception $oPreviousException = null, ?stdClass $oResponse = null) {
        
        // make sure everything is assigned properly
        parent::__construct($sMessage, $iCode, $oPreviousException);
        
        $this->oResponse = $oResponse;

    }
    
    
    /**
     * Returns detailed error information.
     *
     * @return stdClass|null
     */
    public function GetResponse() : ?stdClass {

        return $this->oResponse;

    }

    /**
     * Returns JSON-encoded detailed error information.
     *
     * @return string
     */
    public function GetResponseAsJSON() : string {

        return json_encode($this->oResponse);

    }

    /**
     * Generates an RestException from an iTop API REST/JSON response.
     *
     * @param stdClass $oResponse The API response.
     * @param Exception|null $oPreviousException
     *
     * @return RestException
     */
    public static function FromResponse(stdClass $oResponse, ?Exception $oPreviousException = null) : RestException {

        return new RestException($oResponse->message, $oResponse->code, $oPreviousException, $oResponse);

    }
    
}