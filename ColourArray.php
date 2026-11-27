<?php
/**
 * Copyright (C) 2019-2026 Graham Breach
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */
/**
 * For more information, please contact <graham@goat1000.com>
 */

namespace Goat1000\SVGGraph;

class ColourArray implements \ArrayAccess {

  private $colours;
  private $count;

  public function __construct($colours)
  {
    $this->count = 0;
    foreach($colours as $c)
    {
      $this->colours[] = is_array($c) ? $c : [$c];
      ++$this->count;
    }
  }

  /**
   * Not used by this class
   */
  public function setup($count) : void
  {
    // count comes from array, not number of bars etc.
  }

  /**
   * always true, because it wraps around
   */
  public function offsetExists($offset) : bool
  {
    return true;
  }

  /**
   * return the colour
   */
  public function offsetGet($offset) : array
  {
    return $this->colours[$offset % $this->count];
  }

  public function offsetSet($offset, $value) : void
  {
    $this->colours[$offset % $this->count] =
      is_array($value) ? $value : [$value];
  }

  public function offsetUnset($offset) : void
  {
    throw new \Exception('Unexpected offsetUnset');
  }
}

