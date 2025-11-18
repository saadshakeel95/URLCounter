<?php

namespace Threecolts\Phptest;

class UrlCounter
{
    /**
     * This function counts how many unique normalized valid URLs were passed to the function
     *
     * Accepts a list of URLs
     *
     * Example:
     *
     * input: ['https://example.com']
     * output: 1
     *
     * Notes:
     *  - assume none of the URLs have authentication information (username, password).
     *
     * Normalized URL:
     *  - process in which a URL is modified and standardized: https://en.wikipedia.org/wiki/URL_normalization
     *
     *    For example.
     *    These 2 urls are the same:
     *    input: ["https://example.com", "https://example.com/"]
     *    output: 1
     *
     *    These 2 are not the same:
     *    input: ["https://example.com", "http://example.com"]
     *    output 2
     *
     *    These 2 are the same:
     *    input: ["https://example.com?", "https://example.com"]
     *    output: 1
     *
     *    These 2 are the same:
     *    input: ["https://example.com?a=1&b=2", "https://example.com?b=2&a=1"]
     *    output: 1
     */

    /* @var $urls : string[] */
    public function countUniqueUrls( $urls)
    {
        $urlLength=count($urls)-1;
        $uniqueUrls=[];
        for($i=0; $i<=$urlLength; $i++){ 
            $result=0;   
            $parseURL= parse_url($urls[$i]);
            if($parseURL){
                $scheme='http';
                $host='';
                $query='';
                if (isset($parseURL['query'])) {
                    parse_str($parseURL['query'], $queryParams);
                    ksort($queryParams);
                    $query = http_build_query($queryParams);
                   
                }
                if(isset($parseURL['scheme'])){
                    $scheme= strtolower(trim($parseURL['scheme']));
                    
                }
                if(isset($parseURL['host'])){
                    $host= strtolower(trim($parseURL['host']));
                }
                $fullURL = $scheme.'://'.$host;
                if ($query) {
                    $fullURL .= '?'.$query;
                }
                $uniqueUrls[] = $fullURL;
                $result=count(array_unique($uniqueUrls));
            }
        }
        return $result;
    }

    /**
     * This function counts how many unique normalized valid URLs were passed to the function per top level domain
     *
     * A top level domain is a domain in the form of example.com. Assume all top level domains end in .com
     * subdomain.example.com is not a top level domain.
     *
     * Accepts a list of URLs
     *
     * Example:
     *
     * input: ["https://example.com"]
     * output: ["example.com" => 1]
     *
     * input: ["https://example.com", "https://subdomain.example.com"]
     * output: ["example.com" => 2]
     *
     */
    /* @var $urls : string[] */
    public function countUniqueUrlsPerTopLevelDomain($urls)
    {
        $uniqueURLs=[];
        $urlLength=count($urls)-1;
        $topLevelCount=[];
        for($i=0; $i<=$urlLength; $i++){
            $host = parse_url($urls[$i], PHP_URL_HOST);
            $comExist = substr($host, strrpos($host, '.'));
            $hostData = explode('.', $host);
            $checkDomain = implode('.', array_slice($hostData, -2));
            $validURL = strtok($urls[$i], '?#');
          
            if (!isset($uniqueURLs[$checkDomain])) {
                $uniqueURLs[$checkDomain] = [];
            }
            if (!in_array($validURL, $uniqueURLs[$checkDomain])) {
                $uniqueURLs[$checkDomain][] = $validURL;
            }    
        }
        foreach ($uniqueURLs as $key => $value) {
            $topLevelCount[$key] = count($value);
        }
        return $topLevelCount;
    }
}

$urlCounter=new UrlCounter();
$urlCounter->countUniqueUrls(["https://example.com", "https://example.com/"]);
$urlCounter->countUniqueUrlsPerTopLevelDomain( ["https://example.com", "https://subdomain.example.com"]);

