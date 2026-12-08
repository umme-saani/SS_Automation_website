<?php

namespace App\Http\Controllers\Voyager;

use TCG\Voyager\Database\Types\Type;
use TCG\Voyager\Http\Controllers\VoyagerDatabaseController as BaseVoyagerDatabaseController;

class VoyagerDatabaseController extends BaseVoyagerDatabaseController
{
    /**
     * MySQL column types offered by the database editor.
     */
    private const COLUMN_TYPES = [
        'tinyint', 'smallint', 'mediumint', 'integer', 'bigint', 'decimal', 'float', 'double',
        'char', 'varchar', 'tinytext', 'text', 'mediumtext', 'longtext',
        'date', 'datetime', 'year', 'time', 'timestamp',
        'enum', 'set', 'json',
        'bit', 'binary', 'varbinary', 'tinyblob', 'blob', 'mediumblob', 'longblob',
        'geometry', 'point', 'linestring', 'polygon',
        'multipoint', 'multilinestring', 'multipolygon', 'geometrycollection',
    ];

    /**
     * Voyager derives its type list from a Doctrine mapping that no longer exists
     * on current Laravel versions, which leaves the editor without any column
     * types. Provide the list here.
     */
    protected function prepareDbManager($action, $table = '')
    {
        $db = parent::prepareDbManager($action, $table);

        Type::registerCustomPlatformTypes();

        $db->types = collect(self::COLUMN_TYPES)
            ->filter(fn ($name) => Type::hasType($name))
            ->map(fn ($name) => array_merge(Type::toArray(Type::getType($name)), ['name' => $name]))
            ->groupBy('category');

        return $db;
    }
}
