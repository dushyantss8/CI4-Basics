<?php

if (!function_exists("string_to_uppercase")) {
    
    /**
     * Method string_to_uppercase
     * Sample helper function (For demonstration purposes only)
     *
     * @param string $name [explicite description]
     *
     * @return string
     */
    function stringToUpper(string $name): string
    {
        return strtoupper($name);
    }
}
