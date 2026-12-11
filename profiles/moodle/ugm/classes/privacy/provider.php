<?php
namespace theme_ugm\privacy;

/** Tema tidak menyimpan data pribadi. */
class provider implements \core_privacy\local\metadata\null_provider {
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
