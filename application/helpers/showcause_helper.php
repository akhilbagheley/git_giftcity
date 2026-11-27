<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Get Show Cause Status Text
 *
 * @param int|null $scnResponseStatus
 * @return string
 */
function showCauseStatusText($scnResponseStatus)
{
    if ($scnResponseStatus === null) return 'Not Issued';
    if ((int)$scnResponseStatus === 0) return 'Issued (Pending)';
    if ((int)$scnResponseStatus === 1) return 'Issued (Complied)';

    return 'Unknown';
}

/**
 * Get Show Cause Marks Received
 *
 * Pending → 0
 * Not Issued / Complied → Full marks
 *
 * @param int|null $scnResponseStatus
 * @param float $perProjectMarks
 * @return float
 */
function showCauseMarksReceived($scnResponseStatus, $perProjectMarks)
{
    // NOT ISSUED → FULL MARKS
    if ($scnResponseStatus === null || $scnResponseStatus === '') {
        return round((float)$perProjectMarks, 2);
    }

    // ISSUED PENDING → ZERO
    if ((int)$scnResponseStatus === 0) {
        return 0;
    }

    // ISSUED COMPLIED → FULL
    if ((int)$scnResponseStatus === 1) {
        return round((float)$perProjectMarks, 2);
    }

    return 0;
}

/**
 * Get Show Cause Row CSS Class
 *
 * @param int|null $scnResponseStatus
 * @return string
 */
// function showCauseRowClass($scnResponseStatus)
// {
//     if ($scnResponseStatus === null) return 'neutral';
//     if ((int)$scnResponseStatus === 0) return 'warn';
//     if ((int)$scnResponseStatus === 1) return 'ok';

//     return 'neutral';
// }

function showCauseRowClass($scnResponseStatus)
{
    // Not Issued OR Complied → green
    if ($scnResponseStatus === null || (int)$scnResponseStatus === 1) {
        return 'ok';
    }

    // Pending → yellow
    if ((int)$scnResponseStatus === 0) {
        return 'warn';
    }

    return 'neutral';
}
