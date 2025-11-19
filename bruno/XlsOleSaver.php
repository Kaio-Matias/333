<?php

/*
 * Copyleft 2002 Johann Hanne
 *
 * This is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 2.1 of the License, or (at your option) any later version.
 *
 * This software is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this software; if not, write to the
 * Free Software Foundation, Inc., 59 Temple Place,
 * Suite 330, Boston, MA  02111-1307 USA
 */

/*
 * This is the Spreadsheet::WriteExcel Perl package ported to PHP
 * Spreadsheet::WriteExcel was written by John McNamara, jmcnamara@cpan.org
 */

class XlsOleSaver {

var $data;
var $_OLEfilename;
var $_filehandle;
var $_fileclosed;
var $_internal_fh;
var $_biff_only;
var $_size_allowed;
var $_biffsize;
var $_booksize;
var $_big_blocks;
var $_list_blocks;
var $_root_start;
var $_block_count;

###############################################################################
#
# new()
#
# Constructor
#
function XlsOleSaver() {

	$this->data           = '';
    $this->_OLEfilename   = '';
    $this->_filehandle    = "";
    $this->_fileclosed    = 0;
    $this->_internal_fh   = 0;
    $this->_biff_only     = 0;
    $this->_size_allowed  = 0;
    $this->_biffsize      = 0;
    $this->_booksize      = 0;
    $this->_big_blocks    = 0;
    $this->_list_blocks   = 0;
    $this->_root_start    = 0;
    $this->_block_count   = 4;
}

###############################################################################
#
# set_size($biffsize)
#
# Set the size of the data to be written to the OLE stream
#
#   $big_blocks = (109 depot block x (128 -1 marker word)
#                 - (1 x end words)) = 13842
#   $maxsize    = $big_blocks * 512 bytes = 7087104
#
function set_size($size) {

//todo orig: ?!    my $maxsize = 7_087_104; # TODO: extend max size
    $maxsize = 7087104; # TODO: extend max size

    if ($size > $maxsize) {
        # croak() won't work here if close() called via DESTROY
//todo
/*
        print STDERR "Maximum file size, $maxsize, exceeded. To create files ".
                     "bigger than this limit please refer to the "            .
                     "Spreadsheet::WriteExcel::Big documentation.\n";
*/

        return ($this->_size_allowed = 0); # TODO Fix this for DESTROY
    }

    $this->_biffsize = $size;

    # Set the min file size to 4k to avoid having to use small blocks
    if ($size > 4096) {
        $this->_booksize = $size;
    } else {
        $this->_booksize = 4096;
    }

    return ($this->_size_allowed = 1);
}

###############################################################################
#
# _calculate_sizes()
#
# Calculate various sizes needed for the OLE stream
#
function _calculate_sizes() {

    $datasize = $this->_booksize;

    if ($datasize % 512 == 0) {
        $this->_big_blocks = $datasize/512;
    } else {
        $this->_big_blocks = floor($datasize/512)+1;
    }
    # There are 127 list blocks and 1 marker blocks for each big block
    # depot + 1 end of chain block
    $this->_list_blocks = floor(($this->_big_blocks)/127)+1;
    $this->_root_start  = $this->_big_blocks;

    #print $this->_biffsize,    "\n";
    #print $this->_big_blocks,  "\n";
    #print $this->_list_blocks, "\n";
}

###############################################################################
#
# close()
#
# Write root entry, big block list and close the filehandle.
# This routine is used to explicitly close the open filehandle without
# having to wait for DESTROY.
#
function close() {

    if (!$this->_size_allowed) {
        return;
    }

    if (!$this->_biff_only) {
        $this->_write_padding();
    }

    if (!$this->_biff_only) {
        $this->_write_property_storage();
    }

    if (!$this->_biff_only) {
        $this->_write_big_block_depot();
    }

    $this->_fileclosed = 1;
}

###############################################################################
#
# DESTROY()
#
# Close the filehandle if it hasn't already been explicitly closed.
#
//todo
/*
function DESTROY() {

    if (not $this->{_fileclosed}) { $this->close() }
}
*/

###############################################################################
#
# write($data)
#
# Write BIFF data to OLE file.
#
function write($data) {

//    # Protect print() from -l on the command line.
//    local $\ = undef;

	$this->data .= $data;
}

###############################################################################
#
# write_header()
#
# Write OLE header block.
#
function write_header() {

    if ($this->_biff_only) {
        return;
    }

    $this->_calculate_sizes();

    $root_start      = $this->_root_start;
    $num_lists       = $this->_list_blocks;

    $id              = pack("NN",   0xD0CF11E0, 0xA1B11AE1);
    $unknown1        = pack("VVVV", 0x00, 0x00, 0x00, 0x00);
    $unknown2        = pack("vv",   0x3E, 0x03);
    $unknown3        = pack("v",    -2);
    $unknown4        = pack("v",    0x09);
    $unknown5        = pack("VVV",  0x06, 0x00, 0x00);
    $num_bbd_blocks  = pack("V",    $num_lists);
    $root_startblock = pack("V",    $root_start);
    $unknown6        = pack("VV",   0x00, 0x1000);
    $sbd_startblock  = pack("V",    -2);
    $unknown7        = pack("VVV",  0x00, -2 ,0x00);
    $unused          = pack("V",    -1);

//    # Protect print() from -l on the command line.
//    local $\ = undef;

	$this->data .= $id;
	$this->data .= $unknown1;
	$this->data .= $unknown2;
	$this->data .= $unknown3;
	$this->data .= $unknown4;
	$this->data .= $unknown5;
    $this->data .= $num_bbd_blocks;
	$this->data .= $root_startblock;
	$this->data .= $unknown6;
	$this->data .= $sbd_startblock;
	$this->data .= $unknown7;

    for ($c=1;$c<=$num_lists;$c++) {
        $root_start++;
		$this->data .= pack("V", $root_start);
    }

    for ($c=$num_lists;$c<=108;$c++) {
		$this->data .= $unused;
    }
}

###############################################################################
#
# _write_big_block_depot()
#
# Write big block depot.
#
function _write_big_block_depot() {

    $num_blocks   = $this->_big_blocks;
    $num_lists    = $this->_list_blocks;
    $total_blocks = $num_lists * 128;
    $used_blocks  = $num_blocks + $num_lists + 2;

    $marker       = pack("V", -3);
    $end_of_chain = pack("V", -2);
    $unused       = pack("V", -1);

//    # Protect print() from -l on the command line.
//    local $\ = undef;

    for ($i=1;$i<=($num_blocks-1);$i++) {
		$this->data .= pack("V", $i);
    }

	$this->data .= $end_of_chain;
	$this->data .= $end_of_chain;

    for ($c=1;$c<=$num_lists;$c++) {
		$this->data .= $marker;
    }

    for ($c=$used_blocks;$c<=$total_blocks;$c++) {
		$this->data .= $unused;
    }
}

###############################################################################
#
# _write_property_storage()
#
# Write property storage. TODO: add summary sheets
#
function _write_property_storage() {

    $rootsize = -2;
    $booksize = $this->_booksize;

    #################  name         type   dir start size
    $this->_write_pps('Root Entry', 0x05,   1,   -2, 0x00);
    $this->_write_pps('Book',       0x02,  -1, 0x00, $booksize);
    $this->_write_pps('',           0x00,  -1, 0x00, 0x0000);
    $this->_write_pps('',           0x00,  -1, 0x00, 0x0000);
}

###############################################################################
#
# _write_pps()
#
# Write property sheet in property storage
#
function _write_pps() {

    $_=func_get_args();

    $name            = $_[0];
    $names           = array();
    $length          = 0;

    if ($name != '') {
        $name   = $_[0] . "\0";
        # Simulate a Unicode string
        $chars=preg_split("''", $name, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($chars as $char) {
            array_push($names, ord($char));
        }
        $length = strlen($name) * 2;
    }

    $rawname         = call_user_func_array('pack', array_merge(array("v*"), $names));
    $zero            = pack("C",  0);

    $pps_sizeofname  = pack("v",  $length);    #0x40
    $pps_type        = pack("v",  $_[1]);      #0x42
    $pps_prev        = pack("V",  -1);         #0x44
    $pps_next        = pack("V",  -1);         #0x48
    $pps_dir         = pack("V",  $_[2]);      #0x4c

    $unknown1        = pack("V",  0);

    $pps_ts1s        = pack("V",  0);          #0x64
    $pps_ts1d        = pack("V",  0);          #0x68
    $pps_ts2s        = pack("V",  0);          #0x6c
    $pps_ts2d        = pack("V",  0);          #0x70
    $pps_sb          = pack("V",  $_[3]);      #0x74
    $pps_size        = pack("V",  $_[4]);      #0x78

//    # Protect print() from -l on the command line.
//    local $\ = undef;

    $this->data .= $rawname;
    $this->data .= str_repeat($zero, (64-$length));
    $this->data .= $pps_sizeofname;
    $this->data .= $pps_type;
    $this->data .= $pps_prev;
    $this->data .= $pps_next;
    $this->data .= $pps_dir;
    $this->data .= str_repeat($unknown1, 5);
    $this->data .= $pps_ts1s;
    $this->data .= $pps_ts1d;
    $this->data .= $pps_ts2d;
    $this->data .= $pps_ts2d;
    $this->data .= $pps_sb;
    $this->data .= $pps_size;
    $this->data .= $unknown1;
}

###############################################################################
#
# _write_padding()
#
# Pad the end of the file
#
function _write_padding() {

    $biffsize = $this->_biffsize;
    //$min_size;

    if ($biffsize < 4096) {
        $min_size = 4096;
    } else {
        $min_size = 512;
    }

//    # Protect print() from -l on the command line.
//    local $\ = undef;

    if ($biffsize % $min_size != 0) {
        $padding  = $min_size - ($biffsize % $min_size);
		$this->data .= str_repeat("\0", $padding);
    }
}

}

?>