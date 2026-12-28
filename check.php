<?php
/******************************************
 * Program: ParsVT CRM Requirements Checker
 * Developer: Hamid Rabiei, Mohammad Hadadpour
 * Release: 1402-03-05
 * Update: 1405-10-07
 * Copyright (C) 2026 ParsVT
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published
 * by the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 ******************************************/
// Capture the real settings before silencing output, so the checks below
// report the server configuration instead of this script's own overrides.
$GLOBALS["PARSVT_CHECKER_ORIGINAL_ERROR_REPORTING"] = error_reporting();
$GLOBALS["PARSVT_CHECKER_ORIGINAL_DISPLAY_ERRORS"] = ini_get("display_errors");
ini_set("display_errors", "Off");
error_reporting(0);
/*
 * ParsVT Requirements Checker
 * Copyright (C) 2026 ParsVT. Developers: Hamid Rabiei, Mohammad Hadadpour.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published
 * by the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

class ParsVT_Check_Requirements {
    public static $displayCapacity = true;
    // Kept in sync with ParsVT_Configuration_Model::$latest_ioncube.
    public static $latest_ioncube = "15.5.1";
    public static $yes = '<svg viewBox="0 0 448 512" class="check" aria-hidden="true" focusable="false"><use href="#icon-check" xlink:href="#icon-check"></use></svg>';
    public static $no = '<svg viewBox="0 0 384 512" class="xmark" aria-hidden="true" focusable="false"><use href="#icon-xmark" xlink:href="#icon-xmark"></use></svg>';

    // ParsVT-supported PHP range, validated by the PHP row below (the
    // ParsVT Configuration model's max is 8.3.38). The checker code itself
    // is kept within PHP 5.6 syntax/functions so it also *runs* unchanged
    // on newer PHP versions (8.4, 8.5, 8.6, ...) when used to inspect such
    // a server — it will then correctly report the PHP version as outside
    // the ParsVT-supported range instead of silently passing it.
    private static $phpMin = "5.6.0";
    private static $phpMax = "8.3.38";

    /*
    List of libraries.
    @var array
    */

    public static $library = [
        "IMAP" => [
            "type" => "f",
            "name" => "imap_open",
            "mandatory" => true,
        ],
        "Zlib" => [
            "type" => "f",
            "name" => "gzinflate",
            "mandatory" => true,
        ],
        "OpenSSL" => [
            "type" => "e",
            "name" => "openssl",
            "mandatory" => true,
        ],
        "cURL" => [
            "type" => "e",
            "name" => "curl",
            "mandatory" => true,
        ],
        "GD" => [
            "type" => "e",
            "name" => "gd",
            "mandatory" => true,
        ],
        "XML" => [
            "type" => "e",
            "name" => "xml",
            "mandatory" => true,
        ],
        "JSON" => [
            "type" => "e",
            "name" => "json",
            "mandatory" => true,
        ],
        "Session" => [
            "type" => "e",
            "name" => "session",
            "mandatory" => true,
        ],
        "DOM" => [
            "type" => "e",
            "name" => "dom",
            "mandatory" => true,
        ],
        "Zip" => [
            "type" => "e",
            "name" => "zip",
            "mandatory" => true,
        ],
        "Multibyte" => [
            "type" => "e",
            "name" => "mbstring",
            "mandatory" => true,
        ],
        "SOAP" => [
            "type" => "e",
            "name" => "soap",
            "mandatory" => true,
        ],
        "Fileinfo" => [
            "type" => "e",
            "name" => "fileinfo",
            "mandatory" => true,
        ],
        "iconv" => [
            "type" => "e",
            "name" => "iconv",
            "mandatory" => true,
        ],
        "Exif" => [
            "type" => "f",
            "name" => "exif_read_data",
            "mandatory" => false,
        ],
        "LDAP" => [
            "type" => "f",
            "name" => "ldap_connect",
            "mandatory" => false,
        ],
        "Sockets" => [
            "type" => "f",
            "name" => "fsockopen",
            "mandatory" => false,
        ],
    ];

    private static function getStabilitIniConf() {
        // Aligned with ParsVT_Configuration_Model::getStabilitIniConf():
        // execution/input/socket timeouts are always recommended at 600.
        $time_limit = 600;

        // Recommended PHP series follows the current PHP version, exactly as
        // in the Configuration model. validatePhp() separately enforces the
        // ParsVT-supported range [phpMin, phpMax] (5.6.0 – 8.3.38), so a
        // server running PHP 8.4+ is reported as unsupported even though
        // this checker itself runs fine there.
        if (version_compare(PHP_VERSION, "5.6.0") >= 0 && version_compare(PHP_VERSION, "7.4.33") <= 0) {
            $phpRecommended = "7.4.x";
        } elseif (version_compare(PHP_VERSION, "7.4.33") > 0) {
            $phpRecommended = "8.3.x";
        } else {
            $phpRecommended = "5.6.x";
        }

        $directiveValues = [
            "PHP" => [
                "recommended" => $phpRecommended,
                "help" => "LBL_PHP_HELP_TEXT",
                "fn" => "validatePhp",
                "max" => self::$phpMax,
            ],
            "ionCube loader" => [
                "recommended" => self::$latest_ioncube,
                "help" => "LBL_IONCUBE_HELP_TEXT",
                "fn" => "validateIonCube",
            ],
            "Encoder version" => [
                "recommended" => false,
                "help" => "LBL_INSTALLED_VERSION_HELP_TEXT",
                "fn" => "validateIonCubeInstalledVersion",
            ],
            "error_reporting" => [
                "recommended" => "E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT",
                "help" => "LBL_ERROR_REPORTING_HELP_TEXT",
                "fn" => "validateErrorReporting",
            ],
            "output_buffering" => [
                "recommended" => "4096",
                "help" => "LBL_OUTPUT_BUFFERING_HELP_TEXT",
                "fn" => "validateOnOffInt",
            ],
            "max_execution_time" => [
                "recommended" => $time_limit,
                "help" => "LBL_MAX_EXECUTION_TIME_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "max_input_time" => [
                "recommended" => $time_limit,
                "help" => "LBL_MAX_INPUT_TIME_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "default_socket_timeout" => [
                "recommended" => $time_limit,
                "help" => "LBL_DEFAULT_SOCKET_TIMEOUT_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "memory_limit" => [
                "recommended" => "512 MB",
                "help" => "LBL_MEMORY_LIMIT_HELP_TEXT",
                "fn" => "validateGreaterMb",
            ],
            "log_errors" => [
                "recommended" => "On",
                "help" => "LBL_LOG_ERRORS_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "file_uploads" => [
                "recommended" => "On",
                "help" => "LBL_FILE_UPLOADS_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "short_open_tag" => [
                "recommended" => "On",
                "help" => "LBL_SHORT_OPEN_TAG_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "post_max_size" => [
                "recommended" => "128 MB",
                "help" => "LBL_POST_MAX_SIZE_HELP_TEXT",
                "fn" => "validateGreaterMb",
            ],
            "upload_max_filesize" => [
                "recommended" => "128 MB",
                "help" => "LBL_UPLOAD_MAX_FILESIZE_HELP_TEXT",
                "fn" => "validateGreaterMb",
            ],
            "max_input_vars" => [
                "recommended" => "10000",
                "help" => "LBL_MAX_INPUT_VARS_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "zlib.output_compression" => [
                "recommended" => "Off",
                "help" => "LBL_ZLIB_OUTPUT_COMPRESSION_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "session.auto_start" => [
                "recommended" => "Off",
                "help" => "LBL_SESSION_AUTO_START_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "session.gc_maxlifetime" => [
                "recommended" => "21600",
                "help" => "LBL_SESSION_GC_MAXLIFETIME_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "session.gc_divisor" => [
                "recommended" => "1000",
                "help" => "LBL_SESSION_GC_DIVISOR_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "session.gc_probability" => [
                "recommended" => "1",
                "help" => "LBL_SESSION_GC_PROBABILITY_HELP_TEXT",
                "fn" => "validateEqual",
            ],
            "mbstring.func_overload" => [
                "recommended" => "Off",
                "help" => "LBL_MBSTRING_FUNC_OVERLOAD_HELP_TEXT",
                "fn" => "validateOnOff",
            ], //Roundcube
            "date.timezone" => [
                "recommended" => false,
                "fn" => "validateTimezone",
            ], //Roundcube
            "allow_url_fopen" => [
                "recommended" => "On",
                "help" => "LBL_ALLOW_URL_FOPEN_HELP_TEXT",
                "fn" => "validateOnOff",
            ], //Roundcube
            "disable_functions" => [
                "recommended" => "",
                "help" => "LBL_DISABLE_FUNCTION_HELP_TEXT",
                "fn" => "validateDisableFunctions",
            ], //Roundcube
        ];
        if (extension_loaded("suhosin")) {
            $directiveValues["suhosin.session.encrypt"] = [
                "recommended" => "Off",
                "fn" => "validateOnOff",
            ]; //Roundcube
            $directiveValues["suhosin.request.max_vars"] = [
                "recommended" => "5000",
                "fn" => "validateGreater",
            ];
            $directiveValues["suhosin.post.max_vars"] = [
                "recommended" => "5000",
                "fn" => "validateGreater",
            ];
            $directiveValues["suhosin.post.max_value_length"] = [
                "recommended" => "1500000",
                "fn" => "validateGreater",
            ];
        }
        return $directiveValues;
    }

    public static function getLibrary() {
        foreach (static::$library as $k => $v) {
            $status = false;
            if ($v["type"] == "f") {
                $status = function_exists($v["name"]);
            } elseif ($v["type"] == "e") {
                $status = extension_loaded($v["name"]);
            }
            static::$library[$k]["status"] = $status ? "Yes" : "No";
        }
        return static::$library;
    }

    /*
    @param $onlyError
    @return array
    */

    public static function getStabilityConf($onlyError = false) {
        $ini = static::getPhpIniConf();
        $conf = static::getStabilitIniConf();
        foreach ($conf as $key => &$value) {
            // Synthetic keys (PHP, ionCube loader, Encoder version) are not
            // present in ini_get_all(); missing directives (e.g.
            // mbstring.func_overload, removed in PHP 8) fall back to "".
            $value["current"] = isset($ini[$key]) ? $ini[$key] : "";
            if (isset($value["fn"])) {
                $value = call_user_func_array([__CLASS__, $value["fn"]], [$value, false]);
                unset($value["fn"]);
            }
        }
        unset($value);
        if ($onlyError) {
            foreach ($conf as $key => $value) {
                if (empty($value["incorrect"])) {
                    unset($conf[$key]);
                }
            }
        }
        return $conf;
    }

    public static function isHttpsRequest() {
        if (isset($_SERVER["HTTPS"]) && !in_array(strtolower((string)$_SERVER["HTTPS"]), ["", "0", "off", "false"], true)) {
            return true;
        }
        if (isset($_SERVER["SERVER_PORT"]) && (int)$_SERVER["SERVER_PORT"] === 443) {
            return true;
        }
        if (!empty($_SERVER["HTTP_X_FORWARDED_PROTO"])) {
            $proto = strtolower(trim((string)explode(",", (string)$_SERVER["HTTP_X_FORWARDED_PROTO"])[0]));
            return $proto === "https";
        }
        return false;
    }

    private static function iniBoolValue($val) {
        if (is_bool($val)) {
            return $val;
        }
        if ($val === null) {
            return false;
        }
        if (is_numeric($val)) {
            return (float)$val != 0.0;
        }
        $text = strtolower(trim((string)$val));
        if (in_array($text, ["on", "true", "yes", "1"], true)) {
            return true;
        }
        if (in_array($text, ["off", "false", "no", "0", ""], true)) {
            return false;
        }
        return (bool)$text;
    }

    /*
    Fetch this script's own HTTP response headers with an isolated stream
    context and a probe flag, so the probe request does not recurse.
    Returns an array with UPPERCASE keys, or null when the headers are
    unavailable (CLI, invalid Host, non-2xx/3xx status, TLS failure).
    */

    private static function fetchOwnHeaders() {
        if (isset($_GET["__parsvt_headers_probe"])) {
            return [];
        }
        // The built-in CLI server is single-threaded on Windows: a probe
        // request would only queue behind this one and burn the timeout.
        if (PHP_SAPI === "cli-server") {
            return null;
        }
        $host = isset($_SERVER["HTTP_HOST"]) ? $_SERVER["HTTP_HOST"] : "";
        $scriptName = isset($_SERVER["SCRIPT_NAME"]) ? $_SERVER["SCRIPT_NAME"] : "";
        if ($host === "" || $scriptName === "") {
            return null;
        }
        // The Host header is client-controlled; only accept a plain host,
        // an IPv4/hostname, or a bracketed IPv6 literal, each with an optional
        // port, so the probe can never turn into a request to an arbitrary URL.
        if (!preg_match('/^(\[[0-9A-Fa-f:]+\]|[A-Za-z0-9.\-]+)(:[0-9]{1,5})?$/', $host)) {
            return null;
        }
        if ($scriptName[0] !== "/") {
            $scriptName = "/" . $scriptName;
        }
        $scheme = self::isHttpsRequest() ? "https" : "http";
        $url = $scheme . "://" . $host . $scriptName . "?__parsvt_headers_probe=1";
        $makeContext = function ($verify) {
            return stream_context_create([
                "http" => [
                    "timeout" => 3,
                    "follow_location" => 0,
                    "ignore_errors" => true,
                ],
                "ssl" => [
                    "verify_peer" => $verify,
                    "verify_peer_name" => $verify,
                ],
            ]);
        };
        $rqheaders = @get_headers($url, 1, $makeContext(true));
        if ($rqheaders === false && strpos($url, "https://") === 0) {
            // Self-signed/local certificates are common on the servers this
            // tool inspects; retry once without verification for this probe
            // only (the global default context is never touched).
            $rqheaders = @get_headers($url, 1, $makeContext(false));
        }
        if (!$rqheaders || !isset($rqheaders[0]) || !is_string($rqheaders[0])) {
            return null;
        }
        if (!preg_match('#^HTTP/\d\.\d\s+[23]\d\d\b#', $rqheaders[0])) {
            return null;
        }
        $headers = [];
        foreach (array_change_key_case($rqheaders, CASE_UPPER) as $name => $value) {
            if (is_numeric($name)) {
                continue;
            }
            if (is_array($value)) {
                $value = (string)end($value);
            }
            $headers[$name] = trim((string)$value);
        }
        return $headers;
    }

    /*
    @param $onlyError
    @return array
    */

    public static function getSecurityConf($onlyError = false) {
        // The entry scripts turn display_errors off to keep the page clean;
        // report the value captured before that override when available.
        $displayErrors = isset($GLOBALS["PARSVT_CHECKER_ORIGINAL_DISPLAY_ERRORS"]) ? $GLOBALS["PARSVT_CHECKER_ORIGINAL_DISPLAY_ERRORS"] : ini_get("display_errors");
        $isHttps = self::isHttpsRequest();
        $directiveValues = [
            "display_errors" => [
                "recommended" => "Off",
                "help" => "LBL_DISPLAY_ERRORS_HELP_TEXT",
                "current" => static::getFlag($displayErrors),
                "status" => self::iniBoolValue($displayErrors),
            ],
            "HTTPS" => [
                "recommended" => "On",
                "help" => "LBL_HTTPS_HELP_TEXT",
                "current" => static::getFlag($isHttps),
                "status" => !$isHttps,
            ],
            "session.use_strict_mode" => [
                "recommended" => "On",
                "help" => "LBL_SESSION_USE_STRICT_MODE_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.use_strict_mode")),
                "status" => !self::iniBoolValue(ini_get("session.use_strict_mode")),
            ],
            "session.use_trans_sid" => [
                "recommended" => "Off",
                "help" => "LBL_SESSION_USE_TRANS_SID_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.use_trans_sid")),
                "status" => self::iniBoolValue(ini_get("session.use_trans_sid")),
            ],
            "session.cookie_httponly" => [
                "recommended" => "On",
                "help" => "LBL_SESSION_COOKIE_HTTPONLY_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.cookie_httponly")),
                "status" => !self::iniBoolValue(ini_get("session.cookie_httponly")),
            ],
            "session.use_only_cookies" => [
                "recommended" => "On",
                "help" => "LBL_SESSION_USE_ONLY_COOKIES_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.use_only_cookies")),
                "status" => !self::iniBoolValue(ini_get("session.use_only_cookies")),
            ],
            "expose_php" => [
                "recommended" => "Off",
                "help" => "LBL_EXPOSE_PHP_HELP_TEXT",
                "current" => static::getFlag(ini_get("expose_php")),
                "status" => self::iniBoolValue(ini_get("expose_php")),
            ],
            "session.cookie_secure" => [
                "recommended" => $isHttps ? "On" : "Off",
                "help" => "LBL_SESSION_COOKIE_SECURE_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.cookie_secure")),
                "status" => $isHttps ? !self::iniBoolValue(ini_get("session.cookie_secure")) : self::iniBoolValue(ini_get("session.cookie_secure")),
            ],
            "Header: X-Frame-Options" => [
                "recommended" => "SAMEORIGIN",
                "help" => "LBL_HEADER_X_FRAME_OPTIONS_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-XSS-Protection" => [
                "recommended" => "1; mode=block",
                "help" => "LBL_HEADER_X_XSS_PROTECTION_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-Content-Type-Options" => [
                "recommended" => "nosniff",
                "help" => "LBL_HEADER_X_CONTENT_TYPE_OPTIONS_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-Robots-Tag" => [
                "recommended" => "none",
                "help" => "LBL_HEADER_X_ROBOTS_TAG_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-Permitted-Cross-Domain-Policies" => [
                "recommended" => "none",
                "help" => "LBL_HEADER_X_PERMITTED_CROSS_DOMAIN_POLICIES_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-Powered-By" => [
                "recommended" => "",
                "help" => "LBL_HEADER_X_POWERED_BY_HELP_TEXT",
                "current" => "?",
            ],
            "Header: Server" => [
                "recommended" => "",
                "help" => "LBL_HEADER_SERVER_HELP_TEXT",
                "current" => "?",
            ],
            "Header: Expect-CT" => [
                "recommended" => "enforce; max-age=3600",
                "help" => "LBL_HEADER_EXPECT_CT_HELP_TEXT",
                "current" => "?",
            ],
            "Header: Referrer-Policy" => [
                "recommended" => "same-origin",
                "help" => "LBL_HEADER_REFERRER_POLICY_HELP_TEXT",
                "current" => "?",
            ],
            "Header: Strict-Transport-Security" => [
                "recommended" => "max-age=31536000; includeSubDomains; preload",
                "help" => "LBL_HEADER_STRICT_TRANSPORT_SECURITY_HELP_TEXT",
                "current" => "?",
            ],
        ];

        $headers = self::fetchOwnHeaders();
        if ($headers === null) {
            // Headers could not be observed (CLI, TLS failure, ...): hide the
            // header rows instead of reporting them as missing/failing.
            foreach (array_keys($directiveValues) as $key) {
                if (strpos($key, "Header: ") === 0) {
                    unset($directiveValues[$key]);
                }
            }
        } else {
            $headerChecks = [
                "X-FRAME-OPTIONS" => ["Header: X-Frame-Options", "sameorigin"],
                "X-XSS-PROTECTION" => ["Header: X-XSS-Protection", "1; mode=block"],
                "X-CONTENT-TYPE-OPTIONS" => ["Header: X-Content-Type-Options", "nosniff"],
                "X-ROBOTS-TAG" => ["Header: X-Robots-Tag", "none"],
                "X-PERMITTED-CROSS-DOMAIN-POLICIES" => ["Header: X-Permitted-Cross-Domain-Policies", "none"],
                "X-POWERED-BY" => ["Header: X-Powered-By", ""],
                "SERVER" => ["Header: Server", ""],
                "REFERRER-POLICY" => ["Header: Referrer-Policy", "same-origin"],
                "EXPECT-CT" => ["Header: Expect-CT", "enforce; max-age=3600"],
                "STRICT-TRANSPORT-SECURITY" => ["Header: Strict-Transport-Security", "max-age=31536000; includesubdomains; preload"],
            ];
            foreach ($headerChecks as $headerName => $check) {
                list($directiveKey, $expected) = $check;
                if ($headerName === "STRICT-TRANSPORT-SECURITY" && !$isHttps && !isset($headers[$headerName])) {
                    // HSTS is only meaningful (and only honored) over HTTPS;
                    // flagging it on a plain-HTTP deployment is noise. The
                    // HTTPS row above already reports the missing TLS.
                    $directiveValues[$directiveKey]["current"] = "(requires HTTPS)";
                    $directiveValues[$directiveKey]["status"] = false;
                } elseif (isset($headers[$headerName])) {
                    $current = $headers[$headerName];
                    $directiveValues[$directiveKey]["current"] = $current;
                    $directiveValues[$directiveKey]["status"] = strtolower(trim($current)) !== $expected;
                } elseif ($expected === "") {
                    $directiveValues[$directiveKey]["current"] = "(absent)";
                    $directiveValues[$directiveKey]["status"] = false;
                } else {
                    $directiveValues[$directiveKey]["current"] = "(missing)";
                    $directiveValues[$directiveKey]["status"] = true;
                }
            }
        }

        if ($onlyError) {
            foreach ($directiveValues as $key => $value) {
                if (empty($value["status"])) {
                    unset($directiveValues[$key]);
                }
            }
        }
        return $directiveValues;
    }

    /*
    Connect to MySQL without leaking exceptions (PHP 8.1+ mysqli throws by
    default) and with a sane connect timeout.
    @return array [bool $success, mysqli|null $connection, string $error]
    */

    public static function connectDatabase($hostname, $username, $password, $database) {
        if (!extension_loaded("mysqli")) {
            return [false, null, "The mysqli extension is not loaded."];
        }
        mysqli_report(MYSQLI_REPORT_OFF);
        $host = trim((string)$hostname);
        $port = null;
        // Accept "host:port" and "[ipv6]:port" as entered in the form or in
        // vtiger's db_server setting; mysqli itself does not parse the port.
        if (preg_match('/^\[([^\]]+)\]:([0-9]{1,5})$/', $host, $m)) {
            $host = $m[1];
            $port = (int)$m[2];
        } elseif (substr_count($host, ":") === 1 && preg_match('/^(.+):([0-9]{1,5})$/', $host, $m)) {
            $host = $m[1];
            $port = (int)$m[2];
        }
        $con = mysqli_init();
        if ($con) {
            $con->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
            if (@$con->real_connect($host, (string)$username, (string)$password, (string)$database, $port)) {
                @$con->set_charset("utf8mb4");
                return [true, $con, ""];
            }
            $error = $con->connect_error ? (string)$con->connect_error : "Unknown connection error.";
            $con->close();
            return [false, null, $error];
        }
        return [false, null, (string)mysqli_connect_error()];
    }

    public static function GetDBStatus($con) {
        $database = (string)(isset($_SESSION["database"]) ? $_SESSION["database"] : "");
        $default_collation_name = "Unknown";
        $default_character_set_name = "";
        $stmt = @mysqli_prepare($con, "SELECT default_collation_name, default_character_set_name FROM information_schema.SCHEMATA WHERE schema_name = ?");
        if (!$stmt) {
            return [true, "Unknown"];
        }
        $stmt->bind_param("s", $database);
        if (!$stmt->execute()) {
            $stmt->close();
            return [true, "Unknown"];
        }
        // get_result() needs mysqlnd, which is not guaranteed on PHP 5.6
        // setups; fall back to bind_result() there.
        if (method_exists($stmt, "get_result")) {
            $result = $stmt->get_result();
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $default_collation_name = (string)$row["default_collation_name"];
                    $default_character_set_name = (string)$row["default_character_set_name"];
                }
                $result->free();
            }
        } else {
            $boundCollation = null;
            $boundCharset = null;
            $stmt->bind_result($boundCollation, $boundCharset);
            while ($stmt->fetch()) {
                $default_collation_name = (string)$boundCollation;
                $default_character_set_name = (string)$boundCharset;
            }
        }
        $stmt->close();
        if ($default_character_set_name === "") {
            return [true, "Unknown"];
        }
        if (in_array($default_character_set_name, ["utf8", "utf8mb3", "utf8mb4"]) && in_array($default_collation_name, ["utf8_general_ci", "utf8_unicode_ci", "utf8_persian_ci", "utf8mb3_general_ci", "utf8mb3_unicode_ci", "utf8mb3_persian_ci", "utf8mb4_general_ci", "utf8mb4_unicode_ci", "utf8mb4_persian_ci"])) {
            return [false, $default_collation_name];
        } elseif ($default_character_set_name == "utf8mb4") {
            return [false, $default_collation_name];
        } else {
            return [true, $default_collation_name];
        }
    }

    /*
    @param type $onlyError
    @return bool
    */

    public static function getDbConf($con, $onlyError = false) {
        $dbstatus = self::GetDBStatus($con);
        // mysqli::stat() is a method, not a property (the old code, copied
        // from the PearDatabase-based model, read it as a property and
        // raised "Undefined property: mysqli::$stat" on PHP 8).
        $serverStat = method_exists($con, "stat") ? @$con->stat() : "";
        if (!is_string($serverStat)) {
            $serverStat = "";
        }
        $directiveValues = [
            "Database engine" => [
                "recommended" => false,
                "current" => "mysql",
                "help" => "LBL_DB_DRIVER_HELP_TEXT",
            ],
            "Engine version" => [
                "recommended" => false,
                "current" => $con->server_info,
            ],
            "Client version" => [
                "recommended" => false,
                "current" => $con->client_info,
            ],
            "Connection status" => [
                "recommended" => false,
                "current" => $con->host_info,
            ],
            "Server information" => [
                "recommended" => false,
                "current" => $serverStat,
            ],
            "Database collation" => [
                "recommended" => "utf8mb4_unicode_ci",
                "current" => $dbstatus[1],
                "status" => $dbstatus[0],
            ],
        ];
        if ($serverStat === "") {
            unset($directiveValues["Server information"]);
        }
        $directiveValues = array_merge($directiveValues, [
            "innodb_lock_wait_timeout" => [
                "recommended" => "600",
                "help" => "LBL_INNODB_LOCK_WAIT_TIMEOUT_HELP_TEXT",
            ],
            "wait_timeout" => [
                "recommended" => "600",
                "help" => "LBL_WAIT_TIMEOUT_HELP_TEXT",
            ],
            "interactive_timeout" => [
                "recommended" => "600",
                "help" => "LBL_INTERACTIVE_TIMEOUT_HELP_TEXT",
            ],
            "sql_mode" => [
                "recommended" => "NO_ENGINE_SUBSTITUTION",
                "help" => "LBL_SQL_MODE_HELP_TEXT",
            ],
            "log_bin_trust_function_creators" => [
                "recommended" => "On",
                "help" => "LBL_LOG_BIN_TRUST_FUNCTION_CREATORS_HELP_TEXT",
            ],
            "max_allowed_packet" => [
                "recommended" => "16 MB",
                "help" => "LBL_MAX_ALLOWED_PACKET_HELP_TEXT",
            ],
            "log_error" => [
                "recommended" => false,
            ],
            "max_connections" => [
                "recommended" => false,
            ],
            "thread_cache_size" => [
                "recommended" => false,
            ],
            "key_buffer_size" => [
                "recommended" => false,
            ],
            "query_cache_size" => [
                "recommended" => false,
            ],
            "tmp_table_size" => [
                "recommended" => false,
            ],
            "max_heap_table_size" => [
                "recommended" => false,
            ],
            "innodb_file_per_table" => [
                "recommended" => "On",
                "help" => "LBL_INNODB_FILE_PER_TABLE_HELP_TEXT",
            ],
            "innodb_stats_on_metadata" => [
                "recommended" => "Off",
                "help" => "LBL_INNODB_STATS_ON_METADATA_HELP_TEXT",
            ],
            "innodb_buffer_pool_instances" => [
                "recommended" => false,
            ],
            "innodb_buffer_pool_size" => [
                "recommended" => false,
            ],
            "innodb_log_file_size" => [
                "recommended" => false,
            ],
            "innodb_io_capacity_max" => [
                "recommended" => false,
            ],
        ]);
        $conf = [];
        // Only fetch the variables this report actually uses instead of the
        // full SHOW VARIABLES output (hundreds of rows on modern servers).
        $wantedVars = ["max_allowed_packet", "key_buffer_size", "query_cache_size", "tmp_table_size", "max_heap_table_size", "innodb_buffer_pool_size", "innodb_log_file_size", "innodb_lock_wait_timeout", "wait_timeout", "interactive_timeout", "sql_mode", "log_error", "max_connections", "thread_cache_size", "innodb_buffer_pool_instances", "innodb_io_capacity_max", "innodb_file_per_table", "innodb_stats_on_metadata", "tx_isolation", "transaction_isolation", "log_bin_trust_function_creators"];
        $result = @mysqli_query($con, "SHOW VARIABLES WHERE Variable_name IN ('" . implode("','", $wantedVars) . "')");
        if (!$result) {
            // SHOW ... WHERE is unavailable on the oldest servers (MySQL 5.6
            // and earlier dialect); fall back to the unfiltered form.
            $result = @mysqli_query($con, "SHOW VARIABLES");
        }
        if ($result) {
            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                $name = isset($row["Variable_name"]) ? $row["Variable_name"] : (isset($row["variable_name"]) ? $row["variable_name"] : null);
                if ($name !== null) {
                    $conf[(string)$name] = (string)(isset($row["Value"]) ? $row["Value"] : (isset($row["value"]) ? $row["value"] : ""));
                }
            }
            mysqli_free_result($result);
        }
        // Byte-sized variables; some (e.g. query_cache_size) were removed in
        // MySQL 8, so only report the ones this server actually provides.
        foreach (["max_allowed_packet", "key_buffer_size", "query_cache_size", "tmp_table_size", "max_heap_table_size", "innodb_buffer_pool_size", "innodb_log_file_size"] as $byteVar) {
            if (isset($conf[$byteVar])) {
                $directiveValues[$byteVar]["current"] = self::showBytes($conf[$byteVar]);
            } else {
                unset($directiveValues[$byteVar]);
            }
        }
        foreach (["innodb_lock_wait_timeout", "wait_timeout", "interactive_timeout", "sql_mode", "log_error", "max_connections", "thread_cache_size", "innodb_buffer_pool_instances", "innodb_io_capacity_max"] as $plainVar) {
            $directiveValues[$plainVar]["current"] = isset($conf[$plainVar]) ? $conf[$plainVar] : "Unknown";
        }
        $directiveValues["innodb_file_per_table"]["current"] = isset($conf["innodb_file_per_table"]) ? ucfirst(strtolower($conf["innodb_file_per_table"])) : "Unknown";
        $directiveValues["innodb_stats_on_metadata"]["current"] = isset($conf["innodb_stats_on_metadata"]) ? ucfirst(strtolower($conf["innodb_stats_on_metadata"])) : "Unknown";

        $username = (string)(isset($_SESSION["username"]) ? $_SESSION["username"] : "");
        $pattern = "%" . addcslashes($username, "%_\\") . "%";
        $log_bin_trust_function_creators_current = "Off";
        $log_bin_trust_function_creators_status = true;
        $stmt = @mysqli_prepare($con, "SELECT 1 FROM information_schema.user_privileges WHERE IS_GRANTABLE = 'YES' AND (PRIVILEGE_TYPE LIKE 'SUPER' OR PRIVILEGE_TYPE LIKE 'CREATE ROUTINE' OR PRIVILEGE_TYPE LIKE 'TRIGGER') AND GRANTEE LIKE ?");
        if ($stmt) {
            $stmt->bind_param("s", $pattern);
            if ($stmt->execute()) {
                $hasPrivilege = false;
                if (method_exists($stmt, "get_result")) {
                    $result2 = $stmt->get_result();
                    $hasPrivilege = ($result2 && $result2->num_rows > 0);
                    if ($result2) {
                        $result2->free();
                    }
                } else {
                    $boundOne = null;
                    $stmt->bind_result($boundOne);
                    $hasPrivilege = (bool)$stmt->fetch();
                }
                if ($hasPrivilege) {
                    $log_bin_trust_function_creators_current = "On";
                    $log_bin_trust_function_creators_status = false;
                }
            }
            $stmt->close();
        }
        if (isset($conf["log_bin_trust_function_creators"])) {
            $directiveValues["log_bin_trust_function_creators"]["current"] = ucfirst(strtolower($conf["log_bin_trust_function_creators"]));
            $status = ucfirst(strtolower($conf["log_bin_trust_function_creators"])) === "On" ? false : true;
            $directiveValues["log_bin_trust_function_creators"]["status"] = ($status === false ? false : $log_bin_trust_function_creators_status);
        } else {
            $directiveValues["log_bin_trust_function_creators"]["current"] = $log_bin_trust_function_creators_current;
            $directiveValues["log_bin_trust_function_creators"]["status"] = $log_bin_trust_function_creators_status;
        }
        if (isset($conf["tx_isolation"])) {
            $directiveValues["tx_isolation"] = ["current" => $conf["tx_isolation"], "recommended" => false];
        }
        if (isset($conf["transaction_isolation"])) {
            $directiveValues["transaction_isolation"] = ["current" => $conf["transaction_isolation"], "recommended" => false];
        }
        if (isset($conf["max_allowed_packet"]) && $conf["max_allowed_packet"] < 16777216) {
            $directiveValues["max_allowed_packet"]["status"] = true;
        }
        if (isset($conf["innodb_lock_wait_timeout"]) && $conf["innodb_lock_wait_timeout"] < 600) {
            $directiveValues["innodb_lock_wait_timeout"]["status"] = true;
        }
        if (isset($conf["wait_timeout"]) && $conf["wait_timeout"] < 600) {
            $directiveValues["wait_timeout"]["status"] = true;
        }
        if (isset($conf["interactive_timeout"]) && $conf["interactive_timeout"] < 600) {
            $directiveValues["interactive_timeout"]["status"] = true;
        }
        if (!empty($conf["sql_mode"]) && (strpos($conf["sql_mode"], "STRICT_TRANS_TABLE") !== false || strpos($conf["sql_mode"], "ONLY_FULL_GROUP_BY") !== false)) {
            $directiveValues["sql_mode"]["status"] = true;
        }
        if ($onlyError) {
            foreach ($directiveValues as $key => $value) {
                if (empty($value["status"])) {
                    unset($directiveValues[$key]);
                }
            }
        }
        return $directiveValues;
    }

    /*
    Get system details.
    @return array
    */

    public static function getSystemInfo() {
        $root_directory = getcwd();
        if ($root_directory === false || $root_directory === "") {
            $root_directory = __DIR__;
        }
        $ini = static::getPhpIniConf();
        $params = ["Local directory" => $root_directory];

        // When the checker sits in a vtiger root, also show the CRM version.
        $vtigerVersionFile = null;
        foreach ([__DIR__ . "/vtigerversion.php", "vtigerversion.php"] as $candidate) {
            if (file_exists($candidate)) {
                $vtigerVersionFile = $candidate;
                break;
            }
        }
        if ($vtigerVersionFile !== null) {
            $vtiger_current_version = null;
            $patch_version = null;
            include $vtigerVersionFile;
            if (!empty($vtiger_current_version)) {
                $params["Vtiger version"] = $vtiger_current_version;
            }
            if (!empty($patch_version)) {
                $params["Patch version"] = $patch_version;
            }
        }

        if (self::$displayCapacity) {
            $total = false;
            $free = false;
            if (function_exists("disk_total_space") && function_exists("disk_free_space") && is_dir($root_directory)) {
                $total = @disk_total_space($root_directory);
                $free = @disk_free_space($root_directory);
            }
            if ($total !== false && $free !== false) {
                $params["Capacity"] = "Total: " . self::showBytes($total) . ", Used: " . self::showBytes($total - $free) . ", Free: " . self::showBytes($free);
            } else {
                $params["Capacity"] = "Unknown";
            }
        }
        $params["Operating system"] = function_exists("php_uname") ? php_uname() : "Unknown";
        if (isset($ini["SAPI"])) {
            $params["Server API"] = $ini["SAPI"];
        }
        if (isset($ini["LOG_FILE"])) {
            $params["Logs"] = $ini["LOG_FILE"];
        }
        if (isset($ini["INI_FILE"])) {
            $params["PHP configuration"] = $ini["INI_FILE"];
        }
        return $params;
    }

    /*
    Get php.ini configuration.
    @return array
    */

    public static function getPhpIniConf() {
        $iniAll = @ini_get_all();
        if (!is_array($iniAll)) {
            $iniAll = [];
        }
        $values = [];
        foreach (static::getStabilitIniConf() as $key => $value) {
            if (isset($iniAll[$key])) {
                $values[$key] = $iniAll[$key]["local_value"];
            }
        }
        $values["PHP"] = PHP_VERSION;
        $values["SAPI"] = PHP_SAPI;
        $values["INI_FILE"] = !function_exists("php_ini_loaded_file") || self::exec_disabled("php_ini_loaded_file") ? "Unable to show for security reasons" : @php_ini_loaded_file();
        $values["INI_FILES"] = !function_exists("php_ini_scanned_files") || self::exec_disabled("php_ini_scanned_files") ? "Unable to show for security reasons" : @php_ini_scanned_files();
        $values["LOG_FILE"] = isset($iniAll["error_log"]["local_value"]) ? $iniAll["error_log"]["local_value"] : "";
        return $values;
    }

    /*
    Validate number greater than recommended.
    @param mixed $row
    @return mixed
    */

    public static function validateGreater($row, $isCli) {
        $current = trim((string)(isset($row["current"]) ? $row["current"] : ""));
        if ($current === "") {
            $row["incorrect"] = true;
        } elseif (is_numeric($current)) {
            $value = (float)$current;
            // 0 and -1 mean "unlimited" for time-related directives.
            if ($value > 0 && $value < (float)$row["recommended"]) {
                $row["incorrect"] = true;
            }
        } else {
            $row["incorrect"] = true;
        }
        return $row;
    }

    /*
    Validate number in bytes greater than recommended.
    @param mixed $row
    @return mixed
    */

    public static function validateGreaterMb($row, $isCli) {
        $current = trim((string)(isset($row["current"]) ? $row["current"] : ""));
        if ($current === "-1") {
            // -1 means "unlimited" (e.g. memory_limit).
            $row["current"] = "Unlimited";
        } else {
            if (self::parseBytes($current) < self::parseBytes($row["recommended"])) {
                $row["incorrect"] = true;
            }
            $row["current"] = self::showBytes($current);
        }
        $row["recommended"] = self::showBytes(self::parseBytes($row["recommended"]));
        return $row;
    }

    /*
    Validate on and off values.
    @param mixed $row
    @return mixed
    */

    public static function validateOnOff($row, $isCli) {
        $current = self::iniBoolValue(isset($row["current"]) ? $row["current"] : null);
        if ($current !== self::iniBoolValue(isset($row["recommended"]) ? $row["recommended"] : "Off")) {
            $row["incorrect"] = true;
        }
        $row["current"] = $current ? "On" : "Off";
        return $row;
    }

    /*
    Validate on, off and int values.
    @param mixed $row
    @return mixed
    */

    public static function validateOnOffInt($row, $isCli) {
        $current = trim((string)(isset($row["current"]) ? $row["current"] : ""));
        if (!$isCli && strtolower($current) !== "on") {
            if (!is_numeric($current) || (int)$current < 4096) {
                $row["incorrect"] = true;
            }
        }
        return $row;
    }

    /*
    Validate equal value "recommended == current".
    @param mixed $row
    @return mixed
    */

    public static function validateEqual($row, $isCli) {
        if ((int)(isset($row["current"]) ? $row["current"] : 0) !== (int)$row["recommended"]) {
            $row["incorrect"] = true;
        }
        return $row;
    }

    /*
    Validate php version. The displayed "recommended" series is dynamic
    (see getStabilitIniConf); correctness is judged against the
    ParsVT-supported range [phpMin, max] (5.6.0 – 8.3.38).
    @param mixed $row
    @return mixed
    */

    public static function validatePhp($row, $isCli) {
        $current = (string)(isset($row["current"]) ? $row["current"] : PHP_VERSION);
        $max = (string)(isset($row["max"]) ? $row["max"] : self::$phpMax);
        if (version_compare($current, self::$phpMin, "<") || version_compare($current, $max, ">")) {
            $row["incorrect"] = true;
        }
        return $row;
    }

    public static function GetIonCubeLoaderVersion() {
        if (function_exists("ioncube_loader_iversion")) {
            $version = (int)ioncube_loader_iversion();
            return sprintf("%d.%d.%d", (int)($version / 10000), (int)(($version / 100) % 100), $version % 100);
        }
        return "Not found!";
    }

    public static function validateIonCubeInstalledVersion($row, $isCli) {
        // Mirrors the Configuration model: the relevant value is which PHP
        // range the installed encoder/loader generation is compatible with.
        if (version_compare(PHP_VERSION, "7.4.0") >= 0) {
            $iconcube_version = "7.4";
            $iconcube_recommended = "Compatible with PHP 7.4.0 and higher";
        } elseif (version_compare(PHP_VERSION, "5.6.0") >= 0) {
            $iconcube_version = "5.6";
            $iconcube_recommended = "Compatible with PHP 5.6.0 to 7.4.33";
        } else {
            $iconcube_version = "5.4";
            $iconcube_recommended = "Compatible with PHP 5.4.0 to 5.4.45";
        }
        $row["current"] = "PHP " . $iconcube_version;
        $row["recommended"] = $iconcube_recommended;
        return $row;
    }

    public static function validateIonCube($row, $isCli) {
        $version = self::GetIonCubeLoaderVersion();
        $row["current"] = $version;
        $row["recommended"] = self::$latest_ioncube;
        // The newest loader generation available depends on the PHP version
        // (10.x is the last for PHP 5.6/7.1, 14.x+ covers 7.2 and later), so
        // the minimum acceptable version follows the running PHP instead of
        // flagging every legacy server as incorrect.
        if (version_compare(PHP_VERSION, "7.2.0") >= 0) {
            $minimumVersion = "14.0.0";
        } elseif (version_compare(PHP_VERSION, "5.6.0") >= 0) {
            $minimumVersion = "10.0.0";
        } else {
            $minimumVersion = "8.0.0";
        }
        if (!function_exists("ioncube_loader_iversion") || version_compare($version, $minimumVersion, "<")) {
            $row["incorrect"] = true;
        }
        return $row;
    }

    /*
    Validate date timezone.
    @param mixed $row
    @return mixed
    */

    public static function validateTimezone($row, $isCli) {
        // vtiger's $default_timezone (loaded from config.inc.php by the entry
        // script) is authoritative when present, mirroring
        // ParsVT_Configuration_Model::validateTimezone(). Note ini_get()
        // reports "UTC" when php.ini sets nothing, so the ini value is only
        // a fallback for the standalone (non-vtiger) deployment.
        $timezone = trim((string)(((isset($GLOBALS["default_timezone"]) ? $GLOBALS["default_timezone"] : "") ?: (ini_get("date.timezone") ?: ""))));
        if ($timezone === "") {
            $row["current"] = "(not set)";
            $row["incorrect"] = true;
            return $row;
        }
        $row["current"] = $timezone;
        try {
            new DateTimeZone($timezone);
        } catch (Exception $e) {
            $row["current"] = "Invalid TimeZone " . $timezone;
            $row["incorrect"] = true;
        }
        return $row;
    }

    /*
    Convert error number to string.
    @param int $value
    @return string[]
    */

    public static function error2string($value) {
        $levels = [];
        $value = (int)$value;
        if (($value & E_ALL) == E_ALL) {
            $levels[] = "E_ALL";
            $value &= ~E_ALL;
        }
        // Built here (instead of a static property) so a future PHP that
        // drops the E_STRICT constant (merged into E_ALL since PHP 8.4)
        // cannot break class loading.
        $levelNames = [
            E_ERROR => "E_ERROR",
            E_WARNING => "E_WARNING",
            E_PARSE => "E_PARSE",
            E_NOTICE => "E_NOTICE",
            E_CORE_ERROR => "E_CORE_ERROR",
            E_CORE_WARNING => "E_CORE_WARNING",
            E_COMPILE_ERROR => "E_COMPILE_ERROR",
            E_COMPILE_WARNING => "E_COMPILE_WARNING",
            E_USER_ERROR => "E_USER_ERROR",
            E_USER_WARNING => "E_USER_WARNING",
            E_USER_NOTICE => "E_USER_NOTICE",
            E_RECOVERABLE_ERROR => "E_RECOVERABLE_ERROR",
            E_DEPRECATED => "E_DEPRECATED",
            E_USER_DEPRECATED => "E_USER_DEPRECATED",
        ];
        if (defined("E_STRICT")) {
            $levelNames[E_STRICT] = "E_STRICT";
        }
        foreach ($levelNames as $level => $name) {
            if (($value & $level) == $level) {
                $levels[] = $name;
            }
        }
        return $levels;
    }

    /*
    Validate error reporting.
    @param mixed $row
    @return mixed
    */

    public static function validateErrorReporting($row, $isCli) {
        // error_reporting() is always an int; use the value captured by the
        // entry script before it zeroes reporting to keep the page clean.
        $original = isset($GLOBALS["PARSVT_CHECKER_ORIGINAL_ERROR_REPORTING"]) ? $GLOBALS["PARSVT_CHECKER_ORIGINAL_ERROR_REPORTING"] : error_reporting();
        $errorReporting = self::error2string((int)$original);
        if (in_array("E_DEPRECATED", $errorReporting, true) || in_array("E_STRICT", $errorReporting, true) || in_array("E_WARNING", $errorReporting, true) || in_array("E_NOTICE", $errorReporting, true) || in_array("E_ALL", $errorReporting, true)) {
            $row["incorrect"] = true;
        }
        $row["current"] = $errorReporting ? implode(" & ", $errorReporting) : "0";
        return $row;
    }

    /*
    Validate disabled functions.
    @param mixed $row
    @return mixed
    */

    public static function validateDisableFunctions($row, $isCli) {
        $functions = [
            "exec",
            "shell_exec",
            "system",
            "ini_set",
            "passthru",
            "popen",
            "curl_exec",
            "readfile",
            "eval",
            "ftp_connect",
            "php_uname",
        ];
        $raw = (string)(@ini_get("disable_functions") ?: "");
        $disabled = [];
        foreach (explode(",", $raw) as $item) {
            $item = trim($item);
            if ($item !== "") {
                $disabled[] = $item;
            }
        }
        $row["current"] = implode(" , ", $disabled);
        foreach ($disabled as $item) {
            if (in_array(strtolower($item), $functions, true)) {
                $row["incorrect"] = true;
            }
        }
        return $row;
    }

    /*
    Get ini flag.
    @param mixed $val
    @return string
    */

    private static function getFlag($val) {
        return self::iniBoolValue($val) ? "On" : "Off";
    }

    public static function getRemoteIP($onlyIP = false) {
        $address = (string)(isset($_SERVER["REMOTE_ADDR"]) ? $_SERVER["REMOTE_ADDR"] : "");
        $remote_ip = [];
        //Append the NGINX X-Real-IP header, if set
        if (!empty($_SERVER["HTTP_X_REAL_IP"])) {
            $remote_ip[] = "X-Real-IP: " . $_SERVER["HTTP_X_REAL_IP"];
        }
        //Append the X-Forwarded-For header, if set
        if (!empty($_SERVER["HTTP_X_FORWARDED_FOR"])) {
            $remote_ip[] = "X-Forwarded-For: " . $_SERVER["HTTP_X_FORWARDED_FOR"];
        }
        if (!empty($remote_ip) && $onlyIP == false) {
            $address .= "(" . implode(",", $remote_ip) . ")";
        }
        return $address;
    }

    public static function parseBytes($str) {
        $str = trim((string)$str);
        if (is_numeric($str)) {
            return floatval($str);
        }
        $bytes = 0.0;
        if (preg_match("/([0-9\.]+)\s*([a-z]*)/i", $str, $regs)) {
            $bytes = floatval($regs[1]);
            switch (strtolower($regs[2])) {
                case "g":
                case "gb":
                    $bytes *= 1073741824;
                    break;
                case "m":
                case "mb":
                    $bytes *= 1048576;
                    break;
                case "k":
                case "kb":
                    $bytes *= 1024;
                    break;
            }
        }
        return floatval($bytes);
    }

    public static function showBytes($bytes, &$unit = null) {
        $bytes = self::parseBytes($bytes);
        if ($bytes < 0) {
            $unit = "B";
            return sprintf("%d ", (int)$bytes) . $unit;
        }
        if ($bytes >= 1073741824) {
            $unit = "GB";
            $gb = $bytes / 1073741824;
            $str = sprintf($gb >= 10 ? "%d " : "%.1f ", $gb) . $unit;
        } elseif ($bytes >= 1048576) {
            $unit = "MB";
            $mb = $bytes / 1048576;
            $str = sprintf($mb >= 10 ? "%d " : "%.1f ", $mb) . $unit;
        } elseif ($bytes >= 1024) {
            $unit = "KB";
            $str = sprintf("%d ", round($bytes / 1024)) . $unit;
        } else {
            $unit = "B";
            $str = sprintf("%d ", (int)$bytes) . $unit;
        }
        return $str;
    }

    public static function getMaxUploadSize() {
        //Find max filesize value
        $maxFileSize = self::parseBytes((string)(ini_get("upload_max_filesize") ?: ""));
        $maxPostSize = self::parseBytes((string)(ini_get("post_max_size") ?: ""));
        if ($maxPostSize > 0 && $maxPostSize < $maxFileSize) {
            $maxFileSize = $maxPostSize;
        }
        return $maxFileSize;
    }

    public static function exec_disabled($value = "exec") {
        $raw = (string)(ini_get("disable_functions") ?: "");
        $disabled = [];
        foreach (explode(",", $raw) as $item) {
            $item = strtolower(trim($item));
            if ($item !== "") {
                $disabled[] = $item;
            }
        }
        return in_array(strtolower((string)$value), $disabled, true);
    }
}
$isHttps = ParsVT_Check_Requirements::isHttpsRequest();
if (session_status() === PHP_SESSION_NONE) {
// The session_start() options array needs PHP 7.0; ini_set() works on
// PHP 5.6 too (session.cookie_samesite is silently ignored before PHP 7.3).
ini_set("session.cookie_httponly", "1");
ini_set("session.cookie_samesite", "Lax");
ini_set("session.cookie_secure", $isHttps ? "1" : "0");
ini_set("session.use_strict_mode", "1");
session_start();
}
if (!headers_sent()) {
// Protect this tool page itself; the Security tab verifies the same
// values through its probe request.
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-Robots-Tag: none");
header("Referrer-Policy: same-origin");
header("Cache-Control: no-store, private");
if ($isHttps) {
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
}
}
if (isset($_GET["__parsvt_headers_probe"])) {
// Header-probe request from getSecurityConf(): the response headers are
// already set above, so stop here instead of re-running the whole checker
// (including a possible database connection) for every page load.
exit;
}
if (!function_exists("newCsrfToken")) {
function newCsrfToken() {
// random_bytes() needs PHP 7.0; fall back to OpenSSL on PHP 5.6.
if (function_exists("random_bytes")) {
return bin2hex(random_bytes(32));
}
$bytes = openssl_random_pseudo_bytes(32);
return $bytes !== false ? bin2hex($bytes) : bin2hex(sha1(uniqid(mt_rand(), true), true));
}
}
if (empty($_SESSION["csrf_token"])) {
$_SESSION["csrf_token"] = newCsrfToken();
}
$csrfToken = (string)$_SESSION["csrf_token"];
if (!function_exists("e")) {
function e($value) {
return htmlspecialchars(is_scalar($value) ? (string)$value : "", ENT_QUOTES, "UTF-8");
}
}
if (isset($_GET["action"]) && $_GET["action"] === "reset" && isset($_GET["token"]) && is_string($_GET["token"]) && hash_equals($csrfToken, $_GET["token"])) {
unset($_SESSION["hostname"]);
unset($_SESSION["database"]);
unset($_SESSION["username"]);
unset($_SESSION["password"]);
$_SESSION["logout"] = true;
header("Location: " . (isset($_SERVER["SCRIPT_NAME"]) ? $_SERVER["SCRIPT_NAME"] : "/index.php"));
exit();
} elseif (empty($_SESSION["logout"])) {
$configFile = __DIR__ . "/config.inc.php";
if (file_exists($configFile)) {
require_once $configFile;
if (isset($dbconfig) && is_array($dbconfig) && !empty($dbconfig)) {
$_SESSION["hostname"] = isset($dbconfig["db_server"]) ? $dbconfig["db_server"] : "";
$_SESSION["database"] = isset($dbconfig["db_name"]) ? $dbconfig["db_name"] : "";
$_SESSION["username"] = isset($dbconfig["db_username"]) ? $dbconfig["db_username"] : "";
$_SESSION["password"] = isset($dbconfig["db_password"]) ? $dbconfig["db_password"] : "";
}
}
}

// Database credentials are accepted via POST only (never via GET/URL),
// guarded by the CSRF token above.
$connection = false;
$dbError = "";
$DbConf = null;
$isPost = ((isset($_SERVER["REQUEST_METHOD"]) ? $_SERVER["REQUEST_METHOD"] : "") === "POST");
if ($isPost && isset($_POST["hostname"], $_POST["database"], $_POST["username"], $_POST["password"])) {
$postedToken = (isset($_POST["csrf_token"]) && is_string($_POST["csrf_token"])) ? $_POST["csrf_token"] : "";
if (!hash_equals($csrfToken, $postedToken)) {
$dbError = "Invalid or missing CSRF token. Please reload the page and try again.";
} else {
$_SESSION["hostname"] = is_string($_POST["hostname"]) ? trim($_POST["hostname"]) : "";
$_SESSION["database"] = is_string($_POST["database"]) ? trim($_POST["database"]) : "";
$_SESSION["username"] = is_string($_POST["username"]) ? trim($_POST["username"]) : "";
$_SESSION["password"] = is_string($_POST["password"]) ? $_POST["password"] : "";
// The submitted credentials are about to live in this session: rotate the
// session id and the CSRF token so neither can be fixated/replayed.
session_regenerate_id(true);
$_SESSION["csrf_token"] = newCsrfToken();
$csrfToken = (string)$_SESSION["csrf_token"];
}
}
if ($dbError === "" && isset($_SESSION["hostname"], $_SESSION["database"], $_SESSION["username"], $_SESSION["password"])) {
list($dbOk, $con, $dbConnectError) = ParsVT_Check_Requirements::connectDatabase($_SESSION["hostname"], $_SESSION["username"], $_SESSION["password"], $_SESSION["database"]);
if (!$dbOk) {
$connection = false;
$dbError = "Failed to connect to MySQL: " . $dbConnectError;
unset($_SESSION["hostname"]);
unset($_SESSION["database"]);
unset($_SESSION["username"]);
unset($_SESSION["password"]);
} else {
$connection = true;
$DbConf = ParsVT_Check_Requirements::getDbConf($con);
mysqli_close($con);
}
}
$Libraries = ParsVT_Check_Requirements::getLibrary();
$STABILITYCONF = ParsVT_Check_Requirements::getStabilityConf(false);
$SYSINFO = ParsVT_Check_Requirements::getSystemInfo();
$Security = ParsVT_Check_Requirements::getSecurityConf();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="referrer" content="same-origin" />
<title>Check system requirements</title>
<style>
/*
 * ParsVT Requirements Checker
 * Copyright (C) 2026 ParsVT. Developers: Hamid Rabiei, Mohammad Hadadpour.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published
 * by the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */
@import "https://fonts.googleapis.com/css?family=Montserrat:400,700|Raleway:300,400";

* {
	margin: 0;
	padding: 0;
}

body {
	background-color: #efefef;
	color: #333;
	font-family: "Raleway";
	height: 100%;
	width: 100%;
	min-height: 100%;
	min-width: 100%;
	padding-bottom: 80px;
}

body h1 {
	text-align: center;
	color: #428bff;
	font-weight: 300;
	padding: 40px 0 20px 0;
	margin: 0;
}

.tabs {
	left: 50%;
	transform: translateX(-50%);
	position: relative;
	background-color: #fff;
	padding: 50px;
	width: 75%;
	box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25), 0 10px 10px rgba(0, 0, 0, 0.22);
	border-radius: 5px;
	min-height: 240px;
	min-width: 240px;
}

@media (max-width: 400px) {
	.tabs {
		width: 70%;
	}
}

.tabs input[name="tab-control"] {
	/* Visually hidden but still focusable/operable by keyboard. */
	position: absolute;
	opacity: 0;
	width: 1px;
	height: 1px;
	overflow: hidden;
}

.tabs input[name="tab-control"]:focus-visible ~ ul > li > label {
	outline: 2px solid #428bff;
	outline-offset: 2px;
	border-radius: 4px;
}

.tabs .content section h2,
.tabs ul li label {
	font-family: "Montserrat";
	font-weight: bold;
	font-size: 18px;
	color: #428bff;
}

.tabs ul {
	list-style-type: none;
	padding-left: 0;
	display: flex;
	flex-direction: row;
	margin-bottom: 10px;
	justify-content: space-between;
	align-items: flex-end;
	flex-wrap: wrap;
}

.tabs ul li {
	box-sizing: border-box;
	flex: 1;
	width: 25%;
	padding: 0 10px;
	text-align: center;
}

.tabs ul li label {
	transition: all 0.3s ease-in-out;
	color: #929daf;
	padding: 5px;
	overflow: hidden;
	text-overflow: ellipsis;
	display: block;
	cursor: pointer;
	transition: all 0.2s ease-in-out;
	white-space: nowrap;
	-webkit-touch-callout: none;
}

.tabs ul li label br {
	display: none;
}

.tabs ul li label svg {
	fill: #929daf;
	height: 1.2em;
	vertical-align: bottom;
	margin-right: 0.2em;
	transition: all 0.2s ease-in-out;
}

.tabs ul li label:hover,
.tabs ul li label:focus,
.tabs ul li label:active {
	outline: 0;
	color: #bec5cf;
}

.tabs ul li label:hover svg,
.tabs ul li label:focus svg,
.tabs ul li label:active svg {
	fill: #bec5cf;
}

.tabs .slider {
	position: relative;
	width: 25%;
	transition: all 0.33s cubic-bezier(0.38, 0.8, 0.32, 1.07);
}

.tabs .slider .indicator {
	position: relative;
	width: 50px;
	max-width: 100%;
	margin: 0 auto;
	height: 4px;
	background: #428bff;
	border-radius: 1px;
}

.tabs .content {
	margin-top: 30px;
}

.tabs .content section {
	display: none;
	animation-name: content;
	animation-direction: normal;
	animation-duration: 0.3s;
	animation-timing-function: ease-in-out;
	animation-iteration-count: 1;
	line-height: 1.4;
}

.tabs .content section h2 {
	color: #428bff;
	display: none;
	width: 100%;
}

.tabs .content section h2::after {
	content: "";
	position: relative;
	display: block;
	width: 30px;
	height: 3px;
	background: #428bff;
	margin-top: 5px;
	left: 1px;
}

.tabs .content section h3 {
	color: #428bff;
	font-family: "Montserrat";
	font-size: 16px;
	padding-bottom: 20px;
	width: 100%;
}

.tabs input[name="tab-control"]:nth-of-type(1):checked~ul>li:nth-child(1)>label {
	cursor: default;
	color: #428bff;
}

.tabs input[name="tab-control"]:nth-of-type(1):checked~ul>li:nth-child(1)>label svg {
	fill: #428bff;
}

@media (max-width: 600px) {
	.tabs input[name="tab-control"]:nth-of-type(1):checked~ul>li:nth-child(1)>label {
		background: rgba(0, 0, 0, 0.08);
	}
}

.tabs input[name="tab-control"]:nth-of-type(1):checked~.slider {
	transform: translateX(-10%);
}

.tabs input[name="tab-control"]:nth-of-type(1):checked~.content>section:nth-child(1) {
	display: block;
}

.tabs input[name="tab-control"]:nth-of-type(2):checked~ul>li:nth-child(2)>label {
	cursor: default;
	color: #428bff;
}

.tabs input[name="tab-control"]:nth-of-type(2):checked~ul>li:nth-child(2)>label svg {
	fill: #428bff;
}

@media (max-width: 600px) {
	.tabs input[name="tab-control"]:nth-of-type(2):checked~ul>li:nth-child(2)>label {
		background: rgba(0, 0, 0, 0.08);
	}
}

.tabs input[name="tab-control"]:nth-of-type(2):checked~.slider {
	transform: translateX(70%);
}

.tabs input[name="tab-control"]:nth-of-type(2):checked~.content>section:nth-child(2) {
	display: block;
}

.tabs input[name="tab-control"]:nth-of-type(3):checked~ul>li:nth-child(3)>label {
	cursor: default;
	color: #428bff;
}

.tabs input[name="tab-control"]:nth-of-type(3):checked~ul>li:nth-child(3)>label svg {
	fill: #428bff;
}

@media (max-width: 600px) {
	.tabs input[name="tab-control"]:nth-of-type(3):checked~ul>li:nth-child(3)>label {
		background: rgba(0, 0, 0, 0.08);
	}
}

.tabs input[name="tab-control"]:nth-of-type(3):checked~.slider {
	transform: translateX(150%);
}

.tabs input[name="tab-control"]:nth-of-type(3):checked~.content>section:nth-child(3) {
	display: block;
}

.tabs input[name="tab-control"]:nth-of-type(4):checked~ul>li:nth-child(4)>label {
	cursor: default;
	color: #428bff;
}

.tabs input[name="tab-control"]:nth-of-type(4):checked~ul>li:nth-child(4)>label svg {
	fill: #428bff;
}

@media (max-width: 600px) {
	.tabs input[name="tab-control"]:nth-of-type(4):checked~ul>li:nth-child(4)>label {
		background: rgba(0, 0, 0, 0.08);
	}
}

.tabs input[name="tab-control"]:nth-of-type(4):checked~.slider {
	transform: translateX(230%);
}

.tabs input[name="tab-control"]:nth-of-type(4):checked~.content>section:nth-child(4) {
	display: block;
}

.tabs input[name="tab-control"]:nth-of-type(5):checked~ul>li:nth-child(5)>label {
	cursor: default;
	color: #428bff;
}

.tabs input[name="tab-control"]:nth-of-type(5):checked~ul>li:nth-child(5)>label svg {
	fill: #428bff;
}

@media (max-width: 600px) {
	.tabs input[name="tab-control"]:nth-of-type(5):checked~ul>li:nth-child(5)>label {
		background: rgba(0, 0, 0, 0.08);
	}
}

.tabs input[name="tab-control"]:nth-of-type(5):checked~.slider {
	transform: translateX(310%);
}

.tabs input[name="tab-control"]:nth-of-type(5):checked~.content>section:nth-child(5) {
	display: block;
}

@keyframes content {
	from {
		opacity: 0;
		transform: translateY(5%);
	}

	to {
		opacity: 1;
		transform: translateY(0%);
	}
}

@media (max-width: 1000px) {
	.tabs ul li label {
		white-space: initial;
	}

	.tabs ul li label br {
		display: initial;
	}

	.tabs ul li label svg {
		height: 1.5em;
		margin-right: 0;
	}
}

@media (max-width: 600px) {
	.tabs ul li label {
		padding: 5px;
		border-radius: 5px;
	}

	.tabs ul li label span {
		display: none;
	}

	.tabs .slider {
		display: none;
	}

	.tabs .content {
		margin-top: 20px;
	}

	.tabs .content section h2 {
		display: block;
		padding-bottom: 20px;
	}
}

.align {
	display: grid;
	place-items: center;
	padding: 10px;
}

.grid {
	inline-size: 90%;
	margin-inline: auto;
	max-inline-size: 20rem;
}

.icons {
	display: none;
}

.icon-login {
	block-size: 1em;
	display: inline-block;
	fill: #eee;
	inline-size: 1em;
	vertical-align: middle;
}

input {
	background-image: none;
	border: 0;
	color: inherit;
	font: inherit;
	margin: 0;
	outline: 0;
	padding: 0;
	transition: background-color 0.3s;
}

input[type="submit"] {
	cursor: pointer;
}

.form {
	display: grid;
	gap: 0.875rem;
}

.form input[type="password"],
.form input[type="text"],
.form input[type="submit"] {
	inline-size: 100%;
}

.form-field {
	display: flex;
}

.form-input {
	flex: 1;
}

.login {
	color: #141414;
}

.login label,
.login input[type="text"],
.login input[type="password"],
.login input[type="submit"] {
	border-radius: 0.25rem;
	padding: 0.8rem;
}

.login label {
	background-color: #428bff;
	border-bottom-right-radius: 0;
	border-top-right-radius: 0;
	padding-inline: 1.25rem;
}

.login input[type="password"],
.login input[type="text"] {
	background-color: #c9deff;
	border-bottom-left-radius: 0;
	border-top-left-radius: 0;
}

.login input[type="password"]:focus,
.login input[type="password"]:hover,
.login input[type="text"]:focus,
.login input[type="text"]:hover {
	background-color: #b3d0ff;
}

.login input[type="submit"] {
	background-color: #428bff;
	color: #eee;
	font-weight: 700;
	text-transform: uppercase;
}

.login input[type="submit"]:focus,
.login input[type="submit"]:hover {
	background-color: #267aff;
}

table {
	width: 100%;
	border-collapse: collapse;
	overflow: hidden;
	border-radius: 5px;
	table-layout: fixed;
	word-wrap: break-word;
}

th,
td {
	padding: 15px;
	background-color: rgba(201, 222, 255, 0.7);
	color: #141414;
}

th {
	text-align: left;
}

td {
	font-family: monospace;
	font-size: 14px;
}

td svg {
	width: 18px;
	vertical-align: top;
}

thead th {
	background-color: #428bff;
	color: #eee;
}

tbody tr {
	transition: background-color 0.2s;
}

tbody tr:hover {
	background-color: #b3d0ff;
}

@media (max-width: 570px) {
	.align {
		overflow-x: auto;
		width: 100%;
	}

	table {
		width: 100% !important;
		vertical-align: bottom;
	}

	thead th {
		vertical-align: top;
	}
}

.check {
	fill: green;
}

.xmark {
	fill: red;
}

a {
	text-decoration: none;
}

.sticky_sidebar a {
	padding: 0 10px;
	color: #428bff;
}

.sticky_sidebar a svg {
	width: 22px;
	fill: #eee;
}

ul.sticky_sidebar {
	position: fixed;
	top: 45%;
	z-index: 9999;
	background: #428bff;
	-webkit-border-top-right-radius: 10px;
	-webkit-border-bottom-right-radius: 10px;
	-moz-border-radius-topright: 10px;
	-moz-border-radius-bottomright: 10px;
	border-top-right-radius: 10px;
	border-bottom-right-radius: 10px;
}

ul.sticky_sidebar li {
	padding: 10px 5px;
}

tr.blink_me.danger {
	background-color: #ff0000;
}

tr.blink_me.warning {
	background-color: #ffdd00;
}

tr.blink_me.danger:hover {
	background-color: #b00000;
}

tr.blink_me.warning:hover {
	background-color: #b09800;
}

.app-footer {
	font-family: monospace;
	font-size: 11px;
	position: fixed;
	bottom: 0px;
	width: 100%;
}

.app-footer p {
	width: 100%;
	text-align: center;
	background: #fbfbfb;
	margin-bottom: 0;
	padding: 4px 0;
	border-top: 1px solid #ddd;
}

</style>
<script>
/*
 * ParsVT Requirements Checker
 * Copyright (C) 2026 ParsVT. Developers: Hamid Rabiei, Mohammad Hadadpour.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published
 * by the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */
document.addEventListener('DOMContentLoaded', function(event) {

	var nVer = navigator.appVersion;
	var nAgt = navigator.userAgent;
	var browserName = navigator.appName;
	var fullVersion = '' + parseFloat(navigator.appVersion);
	var majorVersion = parseInt(navigator.appVersion, 10);
	var nameOffset, verOffset, ix;

	//In Opera, the true version is after "OPR" or after "Version"
	if ((verOffset = nAgt.indexOf('OPR')) != -1) {
		browserName = 'Opera';
		fullVersion = nAgt.substring(verOffset + 4);
		if ((verOffset = nAgt.indexOf('Version')) != -1)
			fullVersion = nAgt.substring(verOffset + 8);
	}
	//In MS Edge on Android/iOS, the true version is after "EdgA"/"EdgiOS"
	else if ((verOffset = nAgt.indexOf('EdgA')) != -1) {
		browserName = 'Microsoft Edge';
		fullVersion = nAgt.substring(verOffset + 5);
	}
	else if ((verOffset = nAgt.indexOf('EdgiOS')) != -1) {
		browserName = 'Microsoft Edge';
		fullVersion = nAgt.substring(verOffset + 7);
	}
	//In MS Edge, the true version is after "Edg" in userAgent
	else if ((verOffset = nAgt.indexOf('Edg')) != -1) {
		browserName = 'Microsoft Edge';
		fullVersion = nAgt.substring(verOffset + 4);
	}
	//In MSIE, the true version is after "MSIE" in userAgent
	else if ((verOffset = nAgt.indexOf('MSIE')) != -1) {
		browserName = 'Microsoft Internet Explorer';
		fullVersion = nAgt.substring(verOffset + 5);
	}
	//In Chrome, the true version is after "Chrome"
	else if ((verOffset = nAgt.indexOf('Chrome')) != -1) {
		browserName = 'Chrome';
		fullVersion = nAgt.substring(verOffset + 7);
	}
	//In Safari, the true version is after "Safari" or after "Version"
	else if ((verOffset = nAgt.indexOf('Safari')) != -1) {
		browserName = 'Safari';
		fullVersion = nAgt.substring(verOffset + 7);
		if ((verOffset = nAgt.indexOf('Version')) != -1)
			fullVersion = nAgt.substring(verOffset + 8);
	}
	//In Firefox, the true version is after "Firefox"
	else if ((verOffset = nAgt.indexOf('Firefox')) != -1) {
		browserName = 'Firefox';
		fullVersion = nAgt.substring(verOffset + 8);
	}
	//In most other browsers, "name/version" is at the end of userAgent
	else if ((nameOffset = nAgt.lastIndexOf(' ') + 1) <
		(verOffset = nAgt.lastIndexOf('/'))) {
		browserName = nAgt.substring(nameOffset, verOffset);
		fullVersion = nAgt.substring(verOffset + 1);
		if (browserName.toLowerCase() == browserName.toUpperCase()) {
			browserName = navigator.appName;
		}
	}
	//Trim the fullVersion string at semicolon/space if present
	if ((ix = fullVersion.indexOf(';')) != -1)
		fullVersion = fullVersion.substring(0, ix);
	if ((ix = fullVersion.indexOf(' ')) != -1)
		fullVersion = fullVersion.substring(0, ix);

	majorVersion = parseInt('' + fullVersion, 10);
	if (isNaN(majorVersion)) {
		fullVersion = '' + parseFloat(navigator.appVersion);
		majorVersion = parseInt(navigator.appVersion, 10);
	}

	var test_canvas = document.createElement('canvas') //Try and create sample canvas element
	var HMTL5 = (test_canvas.getContext) ? true : false

	var OSName = 'Unknown';
	if (window.navigator.userAgent.indexOf('Windows NT 10.0') != -1) OSName = 'Windows 10/11';
	if (window.navigator.userAgent.indexOf('Windows NT 6.3') != -1) OSName = 'Windows 8.1';
	if (window.navigator.userAgent.indexOf('Windows NT 6.2') != -1) OSName = 'Windows 8';
	if (window.navigator.userAgent.indexOf('Windows NT 6.1') != -1) OSName = 'Windows 7';
	if (window.navigator.userAgent.indexOf('Windows NT 6.0') != -1) OSName = 'Windows Vista';
	if (window.navigator.userAgent.indexOf('Windows NT 5.1') != -1) OSName = 'Windows XP';
	if (window.navigator.userAgent.indexOf('Windows NT 5.0') != -1) OSName = 'Windows 2000';
	if (window.navigator.userAgent.indexOf('Mac') != -1) OSName = 'Mac/iOS';
	if (window.navigator.userAgent.indexOf('X11') != -1) OSName = 'UNIX';
	if (window.navigator.userAgent.indexOf('Linux') != -1) OSName = 'Linux';
	var yes = '<svg viewBox="0 0 448 512" class="check" aria-hidden="true" focusable="false"><use href="#icon-check" xlink:href="#icon-check"></use></svg>';
	var no = '<svg viewBox="0 0 384 512" class="xmark" aria-hidden="true" focusable="false"><use href="#icon-xmark" xlink:href="#icon-xmark"></use></svg>';

	function setText(id, value) {
		var el = document.getElementById(id);
		if (el) el.textContent = value;
	}

	function setIcon(id, html) {
		var el = document.getElementById(id);
		if (el) el.innerHTML = html;
	}

	setText('screenheight1', screen.height);
	setIcon('screenheight2', (screen.height < 768 ? no : yes));

	setText('screenwidth1', screen.width);
	setIcon('screenwidth2', (screen.width < 1025 ? no : yes));

	setText('userAgent1', navigator.userAgent);
	setIcon('userAgent2', yes);

	setText('cookieEnabled1', navigator.cookieEnabled);
	setIcon('cookieEnabled2', (navigator.cookieEnabled ? yes : no));

	setText('browserName1', browserName + ' v' + fullVersion);
	setIcon('browserName2', yes);

	setText('HTML1', HMTL5);
	setIcon('HTML2', (HMTL5 ? yes : no));

	setText('OS1', OSName);
	setIcon('OS2', yes);
});

</script>
</head>
<body>
<h1>Checking Pre-Requisites Before Installation ParsVT CRM</h1>
<p style="text-align:center;color:#b00000;padding-bottom:15px;">This checker exposes server information. Remove it from the server after you have finished checking.</p>
<div class="tabs">
<input type="radio" id="tab1" name="tab-control" checked>
<input type="radio" id="tab2" name="tab-control">
<input type="radio" id="tab3" name="tab-control">
<input type="radio" id="tab4" name="tab-control">
<input type="radio" id="tab5" name="tab-control">
<ul>
<li title="Database Information">
<label for="tab1" role="button">
<svg aria-hidden="true" focusable="false" viewBox="0 0 448 512">
<use href="#icon-database" xlink:href="#icon-database"></use>
</svg>
<br><span>Database Info</span>
</label>
</li>
<li title="PHP Extensions">
<label for="tab2" role="button">
<svg aria-hidden="true" focusable="false" viewBox="0 0 640 512">
<use href="#icon-php" xlink:href="#icon-php"></use>
</svg>
<br><span>PHP Extensions</span>
</label>
</li>
<li title="PHP Configuration">
<label for="tab3" role="button">
<svg aria-hidden="true" focusable="false" viewBox="0 0 640 512">
<use href="#icon-config" xlink:href="#icon-config"></use>
</svg>
<br><span>PHP Config</span>
</label>
</li>
<li title="Security Configuration">
<label for="tab4" role="button">
<svg aria-hidden="true" focusable="false" viewBox="0 0 512 512">
<use href="#icon-security" xlink:href="#icon-security"></use>
</svg>
<br><span>Security Config</span>
</label>
</li>
<li title="Other Information">
<label for="tab5" role="button">
<svg aria-hidden="true" focusable="false" viewBox="0 0 512 512">
<use href="#icon-server" xlink:href="#icon-server"></use>
</svg>
<br><span>Other Info</span>
</label>
</li>
</ul>
<div class="slider">
<div class="indicator"></div>
</div>
<div class="content">
<section>
<?php if ($connection && is_array($DbConf)) { ?>
<div class="align">
<h2>Database Information</h2>
<h3>In database settings there are some recommended settings as well as some settings that we strongly recommend not to use.<br>So, first at all, we DO NOT recommend to have for SQL Mode set STRICT_TRANS_TABLE. We recommend STRICT_TRANS_TABLE turned off.</h3><br>
<table>
<thead><tr><th scope="col">Parameter</th><th scope="col">Current value</th><th scope="col">Recommended</th><th scope="col">Status</th></tr></thead>
<tbody>
<?php foreach ($DbConf as $key => $item) {
$itemStatus = isset($item["status"]) ? $item["status"] : false;
$itemCurrent = isset($item["current"]) ? $item["current"] : "";
$itemRecommended = isset($item["recommended"]) ? $item["recommended"] : false;
$rowAttrs = "";
if ($itemStatus) {
$rowAttrs = 'class="blink_me danger"';
if (!empty($item["help"])) {
$rowAttrs .= ' data-toggle="tooltip" title="' . e($item["help"]) . '"';
}
}
echo "<tr " . $rowAttrs . "><td>" . e($key) . "</td>";
if ($itemRecommended === false) {
echo '<td colspan="3">' . e($itemCurrent) . "</td>";
} else {
echo "<td>" . e($itemCurrent) . "</td>";
echo "<td>" . e($itemRecommended) . "</td>";
echo "<td>" . ($itemStatus ? ParsVT_Check_Requirements::$no : ParsVT_Check_Requirements::$yes) . "</td>";
}
echo "</tr>";
} ?>
</tbody>
</table>
</div>
<?php } ?>
<?php if (!$connection) { ?>
<div id="loginForm">
<div class="align">
<h2>Database Information</h2>
<h3>To obtain more information on MySQL requirements, please enter MySQL database connection information.</h3>
<?php if ($dbError !== "") { ?><h3 style="color:red;"><?php echo e($dbError); ?></h3><?php } ?>
<div class="grid">
<form method="POST" class="form login">
<input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
<div class="form-field">
<label for="login-host">
<svg aria-hidden="true" focusable="false" viewBox="0 0 512 512" class="icon-login">
<use href="#icon-server" xlink:href="#icon-server"></use>
</svg>
</label>
<input autocomplete="off" id="login-host" type="text" name="hostname" class="form-input" placeholder="Host name" value="<?php echo e(isset($_POST["hostname"]) ? $_POST["hostname"] : ""); ?>" required>
</div>
<div class="form-field">
<label for="login-database">
<svg aria-hidden="true" focusable="false" viewBox="0 0 448 512" class="icon-login">
<use href="#icon-database" xlink:href="#icon-database"></use>
</svg>
</label>
<input autocomplete="off" id="login-database" type="text" name="database" class="form-input" placeholder="Database name" value="<?php echo e(isset($_POST["database"]) ? $_POST["database"] : ""); ?>" required>
</div>
<div class="form-field">
<label for="login-username">
<svg aria-hidden="true" focusable="false" viewBox="0 0 448 512" class="icon-login">
<use href="#icon-user" xlink:href="#icon-user"></use>
</svg>
</label>
<input autocomplete="username" id="login-username" type="text" name="username" class="form-input" placeholder="Username" value="<?php echo e(isset($_POST["username"]) ? $_POST["username"] : ""); ?>" required>
</div>
<div class="form-field">
<label for="login-password">
<svg aria-hidden="true" focusable="false" viewBox="0 0 448 512" class="icon-login">
<use href="#icon-lock" xlink:href="#icon-lock"></use>
</svg>
</label>
<input id="login-password" type="password" name="password" class="form-input" placeholder="Password" value="" autocomplete="current-password">
</div>
<div class="form-field"><input type="submit" value="Check Requirements"></div>
</form>
</div>
</div>
</div>
<?php } ?>
</section>
<section>
<div class="align">
<h2>PHP Extensions</h2>
<h3>Following extensions should be enabled for your PHP setup.</h3>
<table>
<thead>
<tr>
<th scope="col">Library</th>
<th scope="col">Mandatory</th>
<th scope="col">Installed</th>
</tr>
</thead>
<tbody>
<?php
foreach ($Libraries as $key => $item) {
$help = $signature = "";
$itemStatus = isset($item["status"]) ? $item["status"] : "No";
$itemMandatory = isset($item["mandatory"]) ? $item["mandatory"] : false;
if ($itemStatus == "No" && $itemMandatory) {
$signature = ' class="blink_me danger" ';
} elseif ($itemStatus == "No") {
$signature = ' class="blink_me warning" ';
}
if (!empty($item["help"])) {
$help = 'data-toggle="tooltip" title="' . e($item["help"]) . '"';
}
$icon = strtolower((string)$itemStatus) == "yes" ? ParsVT_Check_Requirements::$yes : ParsVT_Check_Requirements::$no;
echo "<tr " . $signature . " " . $help . "><td>" . e($key) . "</td><td>" . ($itemMandatory ? "Mandatory" : "Optional") . "</td><td>" . $icon . "</td></tr>";
}
?>
</tbody>
</table>
</div>
</section>
<section>
<div class="align">
<h2>PHP Configuration</h2>
<h3>It is recommended to have php.ini values set as below. In case php.ini requirements are not met, installation process can be still proceeded. This can be adjusted later.</h3>
<table>
<thead>
<tr>
<th scope="col">Parameter</th>
<th scope="col">Current value</th>
<th scope="col">Recommended</th>
<th scope="col">Status</th>
</tr>
</thead>
<tbody>
<?php
foreach ($STABILITYCONF as $key => $item) {
$itemIncorrect = isset($item["incorrect"]) ? $item["incorrect"] : false;
$itemCurrent = isset($item["current"]) ? $item["current"] : "";
$itemRecommended = isset($item["recommended"]) ? $item["recommended"] : false;
$rowAttrs = "";
if ($itemIncorrect) {
$rowAttrs = 'class="blink_me danger"';
if (!empty($item["help"])) {
$rowAttrs .= ' data-toggle="tooltip" title="' . e($item["help"]) . '"';
}
}
echo "<tr " . $rowAttrs . "><td>" . e($key) . "</td>";
if ($itemRecommended === false) {
echo '<td colspan="2">' . e($itemCurrent) . "</td>";
} else {
echo "<td>" . e($itemCurrent) . "</td><td>" . e($itemRecommended) . "</td>";
}
echo "<td>" . ($itemIncorrect ? ParsVT_Check_Requirements::$no : ParsVT_Check_Requirements::$yes) . "</td>";
echo "</tr>";
}
?>
</tbody>
</table>
</div>
</section>
<section>
<div class="align">
<h2>Security Configuration</h2>
<h3>Check server security.</h3>
<table>
<thead>
<tr>
<th scope="col">Parameter</th>
<th scope="col">Current value</th>
<th scope="col">Recommended</th>
<th scope="col">Status</th>
</tr>
</thead>
<tbody><?php foreach ($Security as $key => $item) {$itemStatus = isset($item["status"]) ? $item["status"] : false;$rowAttrs = "";if ($itemStatus) {$rowAttrs = 'class="blink_me danger"';if (!empty($item["help"])) {$rowAttrs .= ' data-toggle="tooltip" title="' . e($item["help"]) . '"';}}echo "<tr " . $rowAttrs . ">";echo "<td>" . e($key) . "</td><td>" . e(isset($item["current"]) ? $item["current"] : "") . "</td><td>" . e(isset($item["recommended"]) ? $item["recommended"] : "") . "</td><td>" . ($itemStatus ? ParsVT_Check_Requirements::$no : ParsVT_Check_Requirements::$yes) . "</td></tr>";}?></tbody>
</table>
</div>
</section>
<section>
<div class="align">
<h2>Other Information</h2>
<h3>Server Information</h3>
<table>
<thead>
<tr>
<th scope="col">Parameter</th>
<th scope="col" colspan="2">Value</th>
</tr>
</thead>
<tbody><?php foreach($SYSINFO as $key=>$item){echo "<tr><td>".e($key).'</td><td colspan="2">'.e($item)."</td></tr>";} ?></tbody>
</table>
</div>
<div class='align'>
<h3>Client Information</h3>
<table>
<thead>
<tr>
<th scope="col">Parameter</th>
<th scope="col" colspan="2">Value</th>
<th scope="col">Status</th>
</tr>
</thead>
<tbody>
<tr>
<td>Browser</td>
<td colspan='2' id="browserName1"></td>
<td id="browserName2"></td>
</tr>
<tr>
<td>User-Agent</td>
<td colspan='2' id="userAgent1"></td>
<td id='userAgent2'></td>
</tr>
<tr>
<td>Operating system</td>
<td colspan='2' id="OS1"></td>
<td id='OS2'></td>
</tr>
<tr>
<td>Cookie enabled</td>
<td colspan='2' id="cookieEnabled1"></td>
<td id='cookieEnabled2'></td>
</tr>
<tr>
<td>HTML5 enabled</td>
<td colspan='2' id="HTML1"></td>
<td id='HTML2'></td>
</tr>
<tr>
<td>Screen width</td>
<td colspan='2' id="screenwidth1"></td>
<td id='screenwidth2'></td>
</tr>
<tr>
<td>Screen height</td>
<td colspan='2' id="screenheight1"></td>
<td id='screenheight2'></td>
</tr>
</tbody>
</table>
</div>
</section>
</div>
</div>
<footer class='app-footer'>
<p><span>Version</span> - 1.1.0 &nbsp;|&nbsp; <span>Patch</span> - 14051007 &nbsp;|&nbsp; <span>© 2026 <a href="https://parsvt.com" target="_blank" rel="noopener">ParsVT</a></span></p>
</footer>
<ul class="sticky_sidebar">
<li>
<a href="#" onClick="window.location.reload();">
<svg aria-hidden="true" focusable="false" viewBox="0 0 512 512">
<use href="#icon-refresh" xlink:href="#icon-refresh"></use>
</svg>
</a>
</li>
<?php if ($connection) { ?>
<li>
<a href="<?php echo e(isset($_SERVER["SCRIPT_NAME"]) ? $_SERVER["SCRIPT_NAME"] : "/index.php"); ?>?action=reset&amp;token=<?php echo e($csrfToken); ?>">
<svg aria-hidden="true" focusable="false" viewBox="0 0 512 512">
<use href="#icon-logout" xlink:href="#icon-logout"></use>
</svg>
</a>
</li>
<?php } ?>
</ul>
<svg xmlns="http://www.w3.org/2000/svg" class="icons">
<symbol id="icon-user">
<path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z" />
</symbol>
<symbol id="icon-lock">
<path d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z" />
</symbol>
<symbol id="icon-database">
<path d="M448 80v48c0 44.2-100.3 80-224 80S0 172.2 0 128V80C0 35.8 100.3 0 224 0S448 35.8 448 80zM393.2 214.7c20.8-7.4 39.9-16.9 54.8-28.6V288c0 44.2-100.3 80-224 80S0 332.2 0 288V186.1c14.9 11.8 34 21.2 54.8 28.6C99.7 230.7 159.5 240 224 240s124.3-9.3 169.2-25.3zM0 346.1c14.9 11.8 34 21.2 54.8 28.6C99.7 390.7 159.5 400 224 400s124.3-9.3 169.2-25.3c20.8-7.4 39.9-16.9 54.8-28.6V432c0 44.2-100.3 80-224 80S0 476.2 0 432V346.1z" />
</symbol>
<symbol id="icon-php">
<path d="M320 104.5c171.4 0 303.2 72.2 303.2 151.5S491.3 407.5 320 407.5c-171.4 0-303.2-72.2-303.2-151.5S148.7 104.5 320 104.5m0-16.8C143.3 87.7 0 163 0 256s143.3 168.3 320 168.3S640 349 640 256 496.7 87.7 320 87.7zM218.2 242.5c-7.9 40.5-35.8 36.3-70.1 36.3l13.7-70.6c38 0 63.8-4.1 56.4 34.3zM97.4 350.3h36.7l8.7-44.8c41.1 0 66.6 3 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7h-70.7L97.4 350.3zm185.7-213.6h36.5l-8.7 44.8c31.5 0 60.7-2.3 74.8 10.7 14.8 13.6 7.7 31-8.3 113.1h-37c15.4-79.4 18.3-86 12.7-92-5.4-5.8-17.7-4.6-47.4-4.6l-18.8 96.6h-36.5l32.7-168.6zM505 242.5c-8 41.1-36.7 36.3-70.1 36.3l13.7-70.6c38.2 0 63.8-4.1 56.4 34.3zM384.2 350.3H421l8.7-44.8c43.2 0 67.1 2.5 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7H417l-32.8 168.7z" />
</symbol>
<symbol id="icon-server">
<path d="M64 32C28.7 32 0 60.7 0 96v64c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zm280 72a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm48 24a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zM64 288c-35.3 0-64 28.7-64 64v64c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V352c0-35.3-28.7-64-64-64H64zm280 72a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm56 24a24 24 0 1 1 48 0 24 24 0 1 1 -48 0z" />
</symbol>
<symbol id="icon-check">
<path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
</symbol>
<symbol id="icon-xmark">
<path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
</symbol>
<symbol id="icon-config">
<path d="M308.5 135.3c7.1-6.3 9.9-16.2 6.2-25c-2.3-5.3-4.8-10.5-7.6-15.5L304 89.4c-3-5-6.3-9.9-9.8-14.6c-5.7-7.6-15.7-10.1-24.7-7.1l-28.2 9.3c-10.7-8.8-23-16-36.2-20.9L199 27.1c-1.9-9.3-9.1-16.7-18.5-17.8C173.9 8.4 167.2 8 160.4 8h-.7c-6.8 0-13.5 .4-20.1 1.2c-9.4 1.1-16.6 8.6-18.5 17.8L115 56.1c-13.3 5-25.5 12.1-36.2 20.9L50.5 67.8c-9-3-19-.5-24.7 7.1c-3.5 4.7-6.8 9.6-9.9 14.6l-3 5.3c-2.8 5-5.3 10.2-7.6 15.6c-3.7 8.7-.9 18.6 6.2 25l22.2 19.8C32.6 161.9 32 168.9 32 176s.6 14.1 1.7 20.9L11.5 216.7c-7.1 6.3-9.9 16.2-6.2 25c2.3 5.3 4.8 10.5 7.6 15.6l3 5.2c3 5.1 6.3 9.9 9.9 14.6c5.7 7.6 15.7 10.1 24.7 7.1l28.2-9.3c10.7 8.8 23 16 36.2 20.9l6.1 29.1c1.9 9.3 9.1 16.7 18.5 17.8c6.7 .8 13.5 1.2 20.4 1.2s13.7-.4 20.4-1.2c9.4-1.1 16.6-8.6 18.5-17.8l6.1-29.1c13.3-5 25.5-12.1 36.2-20.9l28.2 9.3c9 3 19 .5 24.7-7.1c3.5-4.7 6.8-9.5 9.8-14.6l3.1-5.4c2.8-5 5.3-10.2 7.6-15.5c3.7-8.7 .9-18.6-6.2-25l-22.2-19.8c1.1-6.8 1.7-13.8 1.7-20.9s-.6-14.1-1.7-20.9l22.2-19.8zM112 176a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zM504.7 500.5c6.3 7.1 16.2 9.9 25 6.2c5.3-2.3 10.5-4.8 15.5-7.6l5.4-3.1c5-3 9.9-6.3 14.6-9.8c7.6-5.7 10.1-15.7 7.1-24.7l-9.3-28.2c8.8-10.7 16-23 20.9-36.2l29.1-6.1c9.3-1.9 16.7-9.1 17.8-18.5c.8-6.7 1.2-13.5 1.2-20.4s-.4-13.7-1.2-20.4c-1.1-9.4-8.6-16.6-17.8-18.5L583.9 307c-5-13.3-12.1-25.5-20.9-36.2l9.3-28.2c3-9 .5-19-7.1-24.7c-4.7-3.5-9.6-6.8-14.6-9.9l-5.3-3c-5-2.8-10.2-5.3-15.6-7.6c-8.7-3.7-18.6-.9-25 6.2l-19.8 22.2c-6.8-1.1-13.8-1.7-20.9-1.7s-14.1 .6-20.9 1.7l-19.8-22.2c-6.3-7.1-16.2-9.9-25-6.2c-5.3 2.3-10.5 4.8-15.6 7.6l-5.2 3c-5.1 3-9.9 6.3-14.6 9.9c-7.6 5.7-10.1 15.7-7.1 24.7l9.3 28.2c-8.8 10.7-16 23-20.9 36.2L315.1 313c-9.3 1.9-16.7 9.1-17.8 18.5c-.8 6.7-1.2 13.5-1.2 20.4s.4 13.7 1.2 20.4c1.1 9.4 8.6 16.6 17.8 18.5l29.1 6.1c5 13.3 12.1 25.5 20.9 36.2l-9.3 28.2c-3 9-.5 19 7.1 24.7c4.7 3.5 9.5 6.8 14.6 9.8l5.4 3.1c5 2.8 10.2 5.3 15.5 7.6c8.7 3.7 18.6 .9 25-6.2l19.8-22.2c6.8 1.1 13.8 1.7 20.9 1.7s14.1-.6 20.9-1.7l19.8 22.2zM464 304a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/>
</symbol>
<symbol id="icon-security">
<path d="M256 0c4.6 0 9.2 1 13.4 2.9L457.7 82.8c22 9.3 38.4 31 38.3 57.2c-.5 99.2-41.3 280.7-213.6 363.2c-16.7 8-36.1 8-52.8 0C57.3 420.7 16.5 239.2 16 140c-.1-26.2 16.3-47.9 38.3-57.2L242.7 2.9C246.8 1 251.4 0 256 0zm0 66.8V444.8C394 378 431.1 230.1 432 141.4L256 66.8l0 0z"/>
</symbol>
<symbol id="icon-refresh">
<path d='M105.1 202.6c7.7-21.8 20.2-42.3 37.8-59.8c62.5-62.5 163.8-62.5 226.3 0L386.3 160H336c-17.7 0-32 14.3-32 32s14.3 32 32 32H463.5c0 0 0 0 0 0h.4c17.7 0 32-14.3 32-32V64c0-17.7-14.3-32-32-32s-32 14.3-32 32v51.2L414.4 97.6c-87.5-87.5-229.3-87.5-316.8 0C73.2 122 55.6 150.7 44.8 181.4c-5.9 16.7 2.9 34.9 19.5 40.8s34.9-2.9 40.8-19.5zM39 289.3c-5 1.5-9.8 4.2-13.7 8.2c-4 4-6.7 8.8-8.1 14c-.3 1.2-.6 2.5-.8 3.8c-.3 1.7-.4 3.4-.4 5.1V448c0 17.7 14.3 32 32 32s32-14.3 32-32V396.9l17.6 17.5 0 0c87.5 87.4 229.3 87.4 316.7 0c24.4-24.4 42.1-53.1 52.9-83.7c5.9-16.7-2.9-34.9-19.5-40.8s-34.9 2.9-40.8 19.5c-7.7 21.8-20.2 42.3-37.8 59.8c-62.5 62.5-163.8 62.5-226.3 0l-.1-.1L125.6 352H176c17.7 0 32-14.3 32-32s-14.3-32-32-32H48.4c-1.6 0-3.2 .1-4.8 .3s-3.1 .5-4.6 1z'/>
</symbol>
<symbol id="icon-logout">
<path d='M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z'/>
</symbol>
</svg>
</body>
</html>
