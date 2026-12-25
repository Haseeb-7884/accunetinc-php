<?php

namespace App\Checkers;

use RuntimeException;

/** The DNS servers couldn't be reached. Never shown to visitors as a missing record. */
class DnsUnavailable extends RuntimeException {}
