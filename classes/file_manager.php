<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * File manager for the PPT Previewer activity.
 *
 * @package    mod_pptpreviewer
 * @copyright  2026 Patricia Aworeba
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_pptpreviewer;

defined('MOODLE_INTERNAL') || die();

/**
 * Retrieves the uploaded .pptx file from Moodle's file storage and builds
 * authorised pluginfile URLs for it.
 *
 * @package    mod_pptpreviewer
 * @copyright  2026 Patricia Aworeba
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class file_manager {

    /** @var string Component name used in the File API. */
    public const COMPONENT = 'mod_pptpreviewer';

    /** @var string File area holding the presentation. */
    public const FILEAREA = 'pptfile';

    /** @var \context_module Module context of the activity. */
    private $context;

    /** @var int Item id of the stored file (the activity's pptfile value). */
    private $itemid;

    /** @var \stored_file|null Cached file. */
    private $file = null;

    /** @var bool Whether the file lookup has already run. */
    private $loaded = false;

    /**
     * Constructor.
     *
     * @param \context_module $context Module context of the activity.
     * @param int $itemid Item id the file was saved under (the activity's pptfile field).
     */
    public function __construct(\context_module $context, int $itemid) {
        $this->context = $context;
        $this->itemid = $itemid;
    }

    /**
     * Returns the stored .pptx file, or null if none has been uploaded.
     *
     * @return \stored_file|null
     */
    public function get_file(): ?\stored_file {
        if ($this->loaded) {
            return $this->file;
        }
        $this->loaded = true;

        if ($this->itemid <= 0) {
            return null;
        }

        $fs = get_file_storage();
        $files = $fs->get_area_files(
            $this->context->id,
            self::COMPONENT,
            self::FILEAREA,
            $this->itemid,
            'sortorder DESC, id ASC',
            false
        );

        foreach ($files as $file) {
            $extension = strtolower(pathinfo($file->get_filename(), PATHINFO_EXTENSION));
            if ($extension === 'pptx') {
                $this->file = $file;
                break;
            }
        }
        return $this->file;
    }

    /**
     * Whether a .pptx file exists for this activity.
     *
     * @return bool
     */
    public function has_file(): bool {
        return $this->get_file() !== null;
    }

    /**
     * Builds the pluginfile URL of the presentation.
     *
     * @param bool $forcedownload True to force a download instead of inline delivery.
     * @return \moodle_url|null Null when no file exists.
     */
    public function get_file_url(bool $forcedownload = false): ?\moodle_url {
        $file = $this->get_file();
        if ($file === null) {
            return null;
        }
        return \moodle_url::make_pluginfile_url(
            $this->context->id,
            self::COMPONENT,
            self::FILEAREA,
            $this->itemid,
            $file->get_filepath(),
            $file->get_filename(),
            $forcedownload
        );
    }

    /**
     * Builds the forced-download URL of the presentation.
     *
     * @return \moodle_url|null Null when no file exists.
     */
    public function get_download_url(): ?\moodle_url {
        return $this->get_file_url(true);
    }

    /**
     * Returns metadata about the presentation file.
     *
     * @return array|null Keys: filename, filesize, filesizedisplay, mimetype, timemodified. Null when no file exists.
     */
    public function get_file_metadata(): ?array {
        $file = $this->get_file();
        if ($file === null) {
            return null;
        }
        return [
            'filename' => $file->get_filename(),
            'filesize' => (int) $file->get_filesize(),
            'filesizedisplay' => display_size($file->get_filesize()),
            'mimetype' => $file->get_mimetype(),
            'timemodified' => (int) $file->get_timemodified(),
        ];
    }
}