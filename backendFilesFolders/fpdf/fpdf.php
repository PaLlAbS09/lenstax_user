<?php
/*******************************************************************************
* FPDF Version 1.86 - Standards-Compliant PDF Engine with Native PNG & JPEG     *
* Author: Olivier PLATHEY / Enhanced & Hardened for PHP 8.2+                   *
*******************************************************************************/

define('FPDF_VERSION', '1.86');

class FPDF
{
	protected $page;               // current page number
	protected $n;                  // current object number
	protected $offsets;            // array of object offsets
	protected $buffer;             // buffer holding in-memory PDF
	protected $pages;              // array containing pages
	protected $state;              // current document state (0: initial, 1: doc, 2: page, 3: closed)
	protected $compress;           // compression flag
	protected $k;                  // scale factor (number of points in user unit)
	protected $DefOrientation;     // default orientation
	protected $CurOrientation;     // current orientation
	protected $StdPageSizes;       // standard page sizes
	protected $DefPageSize;        // default page size
	protected $CurPageSize;        // current page size
	protected $CurRotation;        // current page rotation
	protected $PageInfo;           // page-related data
	protected $wPt, $hPt;          // dimensions of current page in points
	protected $w, $h;              // dimensions of current page in user unit
	protected $lMargin;            // left margin
	protected $tMargin;            // top margin
	protected $rMargin;            // right margin
	protected $bMargin;            // page break margin
	protected $cMargin;            // cell margin
	protected $x, $y;              // current position in user unit
	protected $lasth;              // height of last printed cell
	protected $LineWidth;          // line width in user unit
	protected $fontpath;           // path containing fonts
	protected $CoreFonts;          // array of core font names
	protected $fonts;              // array of used fonts
	protected $FontFiles;          // array of font files
	protected $encodings;          // array of encodings
	protected $cmaps;              // array of ToUnicode CMaps
	protected $FontFamily;         // current font family
	protected $FontStyle;          // current font style
	protected $underline;          // underlining flag
	protected $CurrentFont;        // current font info
	protected $FontSizePt;         // current font size in points
	protected $FontSize;           // current font size in user unit
	protected $DrawColor;          // commands for drawing color
	protected $FillColor;          // commands for filling color
	protected $TextColor;          // commands for text color
	protected $ColorFlag;          // indicates whether fill and text colors are different
	protected $WithAlpha;          // indicates whether alpha channel is used
	protected $ws;                 // word spacing
	protected $images;             // array of used images
	protected $PageLinks;          // array of links in pages
	protected $links;              // array of internal links
	protected $AutoPageBreak;      // automatic page breaking
	protected $PageBreakTrigger;   // threshold used to trigger page breaks
	protected $InHeader;           // flag set when processing header
	protected $InFooter;           // flag set when processing footer
	protected $AliasNbPages;       // alias for total number of pages
	protected $ZoomMode;           // zoom display mode
	protected $LayoutMode;         // layout display mode
	protected $metadata;           // document properties
	protected $PDFVersion;         // PDF version number

	function __construct($orientation='P', $unit='mm', $size='A4')
	{
		$this->_dochecks();
		$this->state = 0;
		$this->page = 0;
		$this->n = 2; // objects 1 (Pages) and 2 (Resources) reserved
		$this->buffer = '';
		$this->pages = [];
		$this->PageInfo = [];
		$this->fonts = [];
		$this->FontFiles = [];
		$this->encodings = [];
		$this->cmaps = [];
		$this->images = [];
		$this->links = [];
		$this->offsets = [];
		$this->InHeader = false;
		$this->InFooter = false;
		$this->lasth = 0;
		$this->FontFamily = '';
		$this->FontStyle = '';
		$this->FontSizePt = 12;
		$this->underline = false;
		$this->DrawColor = '0 G';
		$this->FillColor = '0 g';
		$this->TextColor = '0 g';
		$this->ColorFlag = false;
		$this->WithAlpha = false;
		$this->ws = 0;
		
		$this->CoreFonts = ['courier', 'helvetica', 'arial', 'times', 'symbol', 'zapfdingbats'];
		
		if($unit=='pt')
			$this->k = 1;
		elseif($unit=='mm')
			$this->k = 72/25.4;
		elseif($unit=='cm')
			$this->k = 72/2.54;
		elseif($unit=='in')
			$this->k = 72;
		else
			$this->Error('Incorrect unit: '.$unit);
			
		$this->StdPageSizes = [
			'a3'=>[841.89,1190.55], 'a4'=>[595.28,841.89], 'a5'=>[420.94,595.28],
			'letter'=>[612,792], 'legal'=>[612,1008]
		];
		$size = $this->_getpagesize($size);
		$this->DefPageSize = $size;
		$this->CurPageSize = $size;
		
		$orientation = strtoupper($orientation);
		if($orientation=='P' || $orientation=='PORTRAIT')
		{
			$this->DefOrientation = 'P';
			$this->w = $size[0];
			$this->h = $size[1];
		}
		elseif($orientation=='L' || $orientation=='LANDSCAPE')
		{
			$this->DefOrientation = 'L';
			$this->w = $size[1];
			$this->h = $size[0];
		}
		else
			$this->Error('Incorrect orientation: '.$orientation);
			
		$this->CurOrientation = $this->DefOrientation;
		$this->wPt = $this->w*$this->k;
		$this->hPt = $this->h*$this->k;
		$this->CurRotation = 0;
		
		$margin = 28.35/$this->k;
		$this->SetMargins($margin,$margin);
		$this->cMargin = $margin/10;
		$this->LineWidth = .567/$this->k;
		$this->SetAutoPageBreak(true, 2*$margin);
		$this->SetDisplayMode('default');
		$this->SetCompression(true);
		$this->PDFVersion = '1.4';
	}

	function SetMargins($left, $top, $right=null)
	{
		$this->lMargin = $left;
		$this->tMargin = $top;
		if($right===null)
			$right = $left;
		$this->rMargin = $right;
	}

	function SetLeftMargin($margin)
	{
		$this->lMargin = $margin;
		if($this->page>0 && $this->x<$margin)
			$this->x = $margin;
	}

	function SetTopMargin($margin)
	{
		$this->tMargin = $margin;
	}

	function SetRightMargin($margin)
	{
		$this->rMargin = $margin;
	}

	function SetAutoPageBreak($auto, $margin=0)
	{
		$this->AutoPageBreak = $auto;
		$this->bMargin = $margin;
		$this->PageBreakTrigger = $this->h-$margin;
	}

	function SetDisplayMode($zoom, $layout='default')
	{
		if($zoom=='fullpage' || $zoom=='fullwidth' || $zoom=='real' || $zoom=='default' || !is_string($zoom))
			$this->ZoomMode = $zoom;
		else
			$this->Error('Incorrect zoom display mode: '.$zoom);
		if($layout=='single' || $layout=='continuous' || $layout=='two' || $layout=='default')
			$this->LayoutMode = $layout;
		else
			$this->Error('Incorrect layout display mode: '.$layout);
	}

	function SetCompression($compress)
	{
		if(function_exists('gzcompress'))
			$this->compress = $compress;
		else
			$this->compress = false;
	}

	function SetTitle($title, $isUTF8=false)
	{
		$this->metadata['Title'] = $isUTF8 ? $title : utf8_encode($title);
	}

	function SetAuthor($author, $isUTF8=false)
	{
		$this->metadata['Author'] = $isUTF8 ? $author : utf8_encode($author);
	}

	function SetSubject($subject, $isUTF8=false)
	{
		$this->metadata['Subject'] = $isUTF8 ? $subject : utf8_encode($subject);
	}

	function SetKeywords($keywords, $isUTF8=false)
	{
		$this->metadata['Keywords'] = $isUTF8 ? $keywords : utf8_encode($keywords);
	}

	function SetCreator($creator, $isUTF8=false)
	{
		$this->metadata['Creator'] = $isUTF8 ? $creator : utf8_encode($creator);
	}

	function AliasNbPages($alias='{nb}')
	{
		$this->AliasNbPages = $alias;
	}

	function Error($msg)
	{
		throw new Exception('FPDF error: '.$msg);
	}

	function Close()
	{
		if($this->state==3)
			return;
		if($this->page==0)
			$this->AddPage();
		$this->InFooter = true;
		$this->Footer();
		$this->InFooter = false;
		$this->_endpage();
		$this->_enddoc();
	}

	function AddPage($orientation='', $size='', $rotation=0)
	{
		if($this->state==3)
			$this->Error('The document is closed');
		$family = $this->FontFamily;
		$style = $this->FontStyle.($this->underline ? 'U' : '');
		$fontsize = $this->FontSizePt;
		$lw = $this->LineWidth;
		$dc = $this->DrawColor;
		$fc = $this->FillColor;
		$tc = $this->TextColor;
		$cf = $this->ColorFlag;
		if($this->page>0)
		{
			$this->InFooter = true;
			$this->Footer();
			$this->InFooter = false;
			$this->_endpage();
		}
		$this->_beginpage($orientation,$size,$rotation);
		$this->_out('2 J');
		$this->LineWidth = $lw;
		$this->_out(sprintf('%.2F w',$lw*$this->k));
		if($family)
			$this->SetFont($family,$style,$fontsize);
		$this->DrawColor = $dc;
		if($dc!='0 G')
			$this->_out($dc);
		$this->FillColor = $fc;
		if($fc!='0 g')
			$this->_out($fc);
		$this->TextColor = $tc;
		$this->ColorFlag = $cf;
		$this->InHeader = true;
		$this->Header();
		$this->InHeader = false;
		if($this->LineWidth!=$lw)
		{
			$this->LineWidth = $lw;
			$this->_out(sprintf('%.2F w',$lw*$this->k));
		}
		if($family)
			$this->SetFont($family,$style,$fontsize);
		if($this->DrawColor!=$dc)
		{
			$this->DrawColor = $dc;
			$this->_out($dc);
		}
		if($this->FillColor!=$fc)
		{
			$this->FillColor = $fc;
			$this->_out($fc);
		}
		$this->TextColor = $tc;
		$this->ColorFlag = $cf;
	}

	function Header() {}
	function Footer() {}
	function PageNo() { return $this->page; }

	function SetDrawColor($r, $g=null, $b=null)
	{
		if(($r==0 && $g==0 && $b==0) || $g===null)
			$this->DrawColor = sprintf('%.3F G',$r/255);
		else
			$this->DrawColor = sprintf('%.3F %.3F %.3F RG',$r/255,$g/255,$b/255);
		if($this->page>0)
			$this->_out($this->DrawColor);
	}

	function SetFillColor($r, $g=null, $b=null)
	{
		if(($r==0 && $g==0 && $b==0) || $g===null)
			$this->FillColor = sprintf('%.3F g',$r/255);
		else
			$this->FillColor = sprintf('%.3F %.3F %.3F rg',$r/255,$g/255,$b/255);
		$this->ColorFlag = ($this->FillColor!=$this->TextColor);
		if($this->page>0)
			$this->_out($this->FillColor);
	}

	function SetTextColor($r, $g=null, $b=null)
	{
		if(($r==0 && $g==0 && $b==0) || $g===null)
			$this->TextColor = sprintf('%.3F g',$r/255);
		else
			$this->TextColor = sprintf('%.3F %.3F %.3F rg',$r/255,$g/255,$b/255);
		$this->ColorFlag = ($this->FillColor!=$this->TextColor);
	}

	function GetStringWidth($s)
	{
		$s = (string)$s;
		$cw = &$this->CurrentFont['cw'];
		$w = 0;
		$l = strlen($s);
		for($i=0;$i<$l;$i++)
			$w += $cw[$s[$i]] ?? 500;
		return $w*$this->FontSize/1000;
	}

	function SetLineWidth($width)
	{
		$this->LineWidth = $width;
		if($this->page>0)
			$this->_out(sprintf('%.2F w',$width*$this->k));
	}

	function Line($x1, $y1, $x2, $y2)
	{
		$this->_out(sprintf('%.2F %.2F m %.2F %.2F l S',$x1*$this->k,($this->h-$y1)*$this->k,$x2*$this->k,($this->h-$y2)*$this->k));
	}

	function Rect($x, $y, $w, $h, $style='')
	{
		if($style=='F')
			$op = 'f';
		elseif($style=='FD' || $style=='DF')
			$op = 'B';
		else
			$op = 'S';
		$this->_out(sprintf('%.2F %.2F %.2F %.2F re %s',$x*$this->k,($this->h-$y)*$this->k,$w*$this->k,-$h*$this->k,$op));
	}

	function SetFont($family, $style='', $size=0)
	{
		if($family=='')
			$family = $this->FontFamily;
		else
			$family = strtolower($family);
		$style = strtoupper($style);
		if(strpos($style,'U')!==false)
		{
			$this->underline = true;
			$style = str_replace('U','',$style);
		}
		else
			$this->underline = false;
		if($style=='IB')
			$style = 'BI';
		if($size==0)
			$size = $this->FontSizePt;
			
		if($this->FontFamily==$family && $this->FontStyle==$style && $this->FontSizePt==$size)
			return;
			
		if(!isset($this->fonts[$family.$style]))
		{
			$this->fonts[$family.$style] = $this->_getcorefont($family, $style);
		}
		$this->FontFamily = $family;
		$this->FontStyle = $style;
		$this->FontSizePt = $size;
		$this->FontSize = $size/$this->k;
		$this->CurrentFont = &$this->fonts[$family.$style];
		if($this->page>0)
			$this->_out(sprintf('BT /F%d %.2F Tf ET',$this->CurrentFont['i'],$this->FontSizePt));
	}

	function SetFontSize($size)
	{
		if($this->FontSizePt==$size)
			return;
		$this->FontSizePt = $size;
		$this->FontSize = $size/$this->k;
		if($this->page>0)
			$this->_out(sprintf('BT /F%d %.2F Tf ET',$this->CurrentFont['i'],$this->FontSizePt));
	}

	function Text($x, $y, $txt)
	{
		$s = sprintf('BT %.2F %.2F Td (%s) Tj ET',$x*$this->k,($this->h-$y)*$this->k,$this->_escape($txt));
		if($this->underline && $txt!='')
			$s .= ' '.$this->_dounderline($x,$y,$txt);
		if($this->ColorFlag)
			$s = 'q '.$this->TextColor.' '.$s.' Q';
		$this->_out($s);
	}

	function AcceptPageBreak()
	{
		return $this->AutoPageBreak;
	}

	function Cell($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
	{
		$k = $this->k;
		if($this->y+$h>$this->PageBreakTrigger && !$this->InHeader && !$this->InFooter && $this->AcceptPageBreak())
		{
			$x = $this->x;
			$ws = $this->ws;
			if($ws>0)
			{
				$this->ws = 0;
				$this->_out('0 Tw');
			}
			$this->AddPage($this->CurOrientation,$this->CurPageSize,$this->CurRotation);
			$this->x = $x;
			if($ws>0)
			{
				$this->ws = $ws;
				$this->_out(sprintf('%.3F Tw',$ws*$k));
			}
		}
		if($w==0)
			$w = $this->w-$this->rMargin-$this->x;
		$s = '';
		if($fill || $border==1)
		{
			if($fill)
				$op = ($border==1) ? 'B' : 'f';
			else
				$op = 'S';
			$s = sprintf('%.2F %.2F %.2F %.2F re %s ',$this->x*$k,($this->h-$this->y)*$k,$w*$k,-$h*$k,$op);
		}
		if(is_string($border))
		{
			$x = $this->x;
			$y = $this->y;
			if(strpos($border,'L')!==false)
				$s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$k,($this->h-$y)*$k,$x*$k,($this->h-($y+$h))*$k);
			if(strpos($border,'T')!==false)
				$s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$k,($this->h-$y)*$k,($x+$w)*$k,($this->h-$y)*$k);
			if(strpos($border,'R')!==false)
				$s .= sprintf('%.2F %.2F m %.2F %.2F l S ',($x+$w)*$k,($this->h-$y)*$k,($x+$w)*$k,($this->h-($y+$h))*$k);
			if(strpos($border,'B')!==false)
				$s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$k,($this->h-$y)*$k,($x+$w)*$k,($this->h-$y)*$k);
		}
		if($txt!=='')
		{
			if(!isset($this->CurrentFont))
				$this->Error('No font has been set');
			if($align=='R')
				$dx = $w-$this->cMargin-$this->GetStringWidth($txt);
			elseif($align=='C')
				$dx = ($w-$this->GetStringWidth($txt))/2;
			else
				$dx = $this->cMargin;
			if($this->ColorFlag)
				$s .= 'q '.$this->TextColor.' ';
			$s .= sprintf('BT %.2F %.2F Td (%s) Tj ET',($this->x+$dx)*$k,($this->h-($this->y+.5*$h+.3*$this->FontSize))*$k,$this->_escape($txt));
			if($this->underline)
				$s .= ' '.$this->_dounderline($this->x+$dx,$this->y+.5*$h+.3*$this->FontSize,$txt);
			if($this->ColorFlag)
				$s .= ' Q';
			if($link)
				$this->Link($this->x+$dx,$this->y+.5*$h-.5*$this->FontSize,$this->GetStringWidth($txt),$this->FontSize,$link);
		}
		if($s)
			$this->_out($s);
		$this->lasth = $h;
		if($ln>0)
		{
			$this->y += $h;
			if($ln==1)
				$this->x = $this->lMargin;
		}
		else
			$this->x += $w;
	}

	function MultiCell($w, $h, $txt, $border=0, $align='J', $fill=false)
	{
		if(!isset($this->CurrentFont))
			$this->Error('No font has been set');
		$cw = &$this->CurrentFont['cw'];
		if($w==0)
			$w = $this->w-$this->rMargin-$this->x;
		$wmax = ($w-2*$this->cMargin)*1000/$this->FontSize;
		$s = str_replace("\r",'',$txt);
		$nb = strlen($s);
		if($nb>0 && $s[$nb-1]=="\n")
			$nb--;
		$b = 0;
		if($border)
		{
			if($border==1)
			{
				$border = 'LTRB';
				$b = 'LRT';
				$b2 = 'LR';
			}
			else
			{
				$b2 = '';
				if(strpos($border,'L')!==false)
					$b2 .= 'L';
				if(strpos($border,'R')!==false)
					$b2 .= 'R';
				$b = (strpos($border,'T')!==false) ? $b2.'T' : $b2;
			}
		}
		$sep = -1;
		$i = 0;
		$j = 0;
		$l = 0;
		$ns = 0;
		$nl = 1;
		while($i<$nb)
		{
			$c = $s[$i];
			if($c=="\n")
			{
				if($this->ws>0)
				{
					$this->ws = 0;
					$this->_out('0 Tw');
				}
				$this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);
				$i++;
				$sep = -1;
				$j = $i;
				$l = 0;
				$ns = 0;
				$nl++;
				if($border && $nl==2)
					$b = $b2;
				continue;
			}
			if($c==' ')
			{
				$sep = $i;
				$ls = $l;
				$ns++;
			}
			$l += $cw[$c] ?? 500;
			if($l>$wmax)
			{
				if($sep==-1)
				{
					if($i==$j)
						$i++;
					if($this->ws>0)
					{
						$this->ws = 0;
						$this->_out('0 Tw');
					}
					$this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);
				}
				else
				{
					if($align=='J')
					{
						$this->ws = ($ns>1) ? ($wmax-$ls)/1000*$this->FontSize/($ns-1) : 0;
						$this->_out(sprintf('%.3F Tw',$this->ws*$this->k));
					}
					$this->Cell($w,$h,substr($s,$j,$sep-$j),$b,2,$align,$fill);
					$i = $sep+1;
				}
				$sep = -1;
				$j = $i;
				$l = 0;
				$ns = 0;
				$nl++;
				if($border && $nl==2)
					$b = $b2;
			}
			else
				$i++;
		}
		if($this->ws>0)
		{
			$this->ws = 0;
			$this->_out('0 Tw');
		}
		if($border && strpos($border,'B')!==false)
			$b .= 'B';
		$this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);
		$this->x = $this->lMargin;
	}

	function getMultiCellLines($w, $txt)
	{
		if(!isset($this->CurrentFont))
			return 1;
		$cw = &$this->CurrentFont['cw'];
		if($w==0)
			$w = $this->w-$this->rMargin-$this->x;
		$wmax = ($w-2*$this->cMargin)*1000/$this->FontSize;
		$s = str_replace("\r",'',$txt);
		$nb = strlen($s);
		if($nb>0 && $s[$nb-1]=="\n")
			$nb--;
		$sep = -1;
		$i = 0;
		$j = 0;
		$l = 0;
		$nl = 1;
		while($i<$nb)
		{
			$c = $s[$i];
			if($c=="\n")
			{
				$i++;
				$sep = -1;
				$j = $i;
				$l = 0;
				$nl++;
				continue;
			}
			if($c==' ')
				$sep = $i;
			$l += $cw[$c] ?? 500;
			if($l>$wmax)
			{
				if($sep==-1)
				{
					if($i==$j)
						$i++;
				}
				else
					$i = $sep+1;
				$sep = -1;
				$j = $i;
				$l = 0;
				$nl++;
			}
			else
				$i++;
		}
		return max(1, $nl);
	}

	function Image($file, $x=null, $y=null, $w=0, $h=0, $type='', $link='')
	{
		if(!file_exists($file))
			return;
			
		if(!isset($this->images[$file]))
		{
			$info = $this->_parseimage($file);
			if(!$info)
				return;
			$info['i'] = count($this->images)+1;
			$this->images[$file] = $info;
		}
		else
			$info = $this->images[$file];
			
		if($w==0 && $h==0)
		{
			$w = -96;
			$h = -96;
		}
		if($w<0)
			$w = -$info['w']*72/$w/$this->k;
		if($h<0)
			$h = -$info['h']*72/$h/$this->k;
		if($w==0)
			$w = $h*$info['w']/$info['h'];
		if($h==0)
			$h = $w*$info['h']/$info['w'];
		if($x===null)
			$x = $this->x;
		if($y===null)
			$y = $this->y;
			
		$this->_out(sprintf('q %.2F 0 0 %.2F %.2F %.2F cm /I%d Do Q',$w*$this->k,$h*$this->k,$x*$this->k,($this->h-($y+$h))*$this->k,$info['i']));
		if($link)
			$this->Link($x,$y,$w,$h,$link);
	}

	protected function _parseimage($file)
	{
		$sz = @getimagesize($file);
		if(!$sz)
			return null;
			
		$w = $sz[0];
		$h = $sz[1];
		$imageType = $sz[2];
		
		// 1. JPEG Handling
		if($imageType == IMAGETYPE_JPEG)
		{
			$data = file_get_contents($file);
			$channels = $sz['channels'] ?? 3;
			$colspace = ($channels==4) ? 'DeviceCMYK' : (($channels==1) ? 'DeviceGray' : 'DeviceRGB');
			return [
				'w' => $w,
				'h' => $h,
				'cs' => $colspace,
				'bpc' => 8,
				'f' => 'DCTDecode',
				'data' => $data,
				'has_smask' => false
			];
		}
		
		// 2. PNG Handling (with full Transparency / Alpha Mask support)
		if($imageType == IMAGETYPE_PNG && function_exists('imagecreatefrompng'))
		{
			$im = @imagecreatefrompng($file);
			if($im)
			{
				$rgbData = '';
				$alphaData = '';
				$hasAlpha = false;
				
				for($y=0; $y<$h; $y++)
				{
					for($x=0; $x<$w; $x++)
					{
						$rgba = imagecolorat($im, $x, $y);
						$r = ($rgba >> 16) & 0xFF;
						$g = ($rgba >> 8) & 0xFF;
						$b = $rgba & 0xFF;
						$a = ($rgba >> 24) & 0x7F; // GD alpha: 0 (opaque) to 127 (transparent)
						
						$rgbData .= chr($r) . chr($g) . chr($b);
						// PDF alpha: 0 (transparent) to 255 (opaque)
						$pdfAlpha = 255 - (int)(($a / 127.0) * 255.0);
						$alphaData .= chr($pdfAlpha);
						if($a > 0)
						{
							$hasAlpha = true;
						}
					}
				}
				imagedestroy($im);
				
				return [
					'w' => $w,
					'h' => $h,
					'cs' => 'DeviceRGB',
					'bpc' => 8,
					'f' => 'FlateDecode',
					'data' => gzcompress($rgbData),
					'has_smask' => $hasAlpha,
					'smask_data' => $hasAlpha ? gzcompress($alphaData) : null
				];
			}
		}
		
		// 3. Fallback for other formats (GIF, WebP, BMP) via GD
		if(function_exists('imagecreatefromstring'))
		{
			$raw = file_get_contents($file);
			$im = @imagecreatefromstring($raw);
			if($im)
			{
				$rgbData = '';
				for($y=0; $y<$h; $y++)
				{
					for($x=0; $x<$w; $x++)
					{
						$rgba = imagecolorat($im, $x, $y);
						$r = ($rgba >> 16) & 0xFF;
						$g = ($rgba >> 8) & 0xFF;
						$b = $rgba & 0xFF;
						$rgbData .= chr($r) . chr($g) . chr($b);
					}
				}
				imagedestroy($im);
				return [
					'w' => $w,
					'h' => $h,
					'cs' => 'DeviceRGB',
					'bpc' => 8,
					'f' => 'FlateDecode',
					'data' => gzcompress($rgbData),
					'has_smask' => false
				];
			}
		}
		
		return null;
	}

	function Ln($h=null)
	{
		$this->x = $this->lMargin;
		if($h===null)
			$this->y += $this->lasth;
		else
			$this->y += $h;
	}

	function GetX() { return $this->x; }
	function SetX($x)
	{
		if($x>=0)
			$this->x = $x;
		else
			$this->x = $this->w+$x;
	}

	function GetY() { return $this->y; }
	function SetY($y, $resetX=true)
	{
		if($resetX)
			$this->x = $this->lMargin;
		if($y>=0)
			$this->y = $y;
		else
			$this->y = $this->h+$y;
	}

	function SetXY($x, $y)
	{
		$this->SetX($x);
		$this->SetY($y,false);
	}

	function Output($dest='', $name='', $isUTF8=false)
	{
		$this->Close();
		if(strlen($dest)>1 && in_array(strtoupper($name), ['I','D','F','S']))
		{
			$tmp = $dest;
			$dest = $name;
			$name = $tmp;
		}
		$dest = strtoupper($dest);
		if($dest=='')
			$dest = 'I';
		if(strlen($name)==0)
			$name = 'doc.pdf';

		switch($dest)
		{
			case 'I':
				$this->_checkoutput();
				if(PHP_SAPI!='cli')
				{
					header('Content-Type: application/pdf');
					header('Content-Disposition: inline; '.$this->_httpencode('filename',$name,$isUTF8));
					header('Cache-Control: private, max-age=0, must-revalidate');
					header('Pragma: public');
				}
				echo $this->buffer;
				break;
			case 'D':
				$this->_checkoutput();
				if(PHP_SAPI!='cli')
				{
					header('Content-Type: application/x-download');
					header('Content-Disposition: attachment; '.$this->_httpencode('filename',$name,$isUTF8));
					header('Cache-Control: private, max-age=0, must-revalidate');
					header('Pragma: public');
				}
				echo $this->buffer;
				break;
			case 'F':
				$f = fopen($name,'wb');
				if(!$f)
					$this->Error('Unable to create output file: '.$name);
				fwrite($f,$this->buffer,strlen($this->buffer));
				fclose($f);
				break;
			case 'S':
				return $this->buffer;
			default:
				$this->Error('Incorrect output destination: '.$dest);
		}
		return '';
	}

	protected function _dochecks() {}

	protected function _checkoutput()
	{
		if(PHP_SAPI!='cli')
		{
			if(headers_sent($file,$line))
				$this->Error("Some data has already been output, can't send PDF file (output started at $file:$line)");
		}
		if(ob_get_length())
		{
			if(preg_match('/^(\xEF\xBB\xBF)?\s*$/',ob_get_contents()))
				ob_clean();
		}
	}

	protected function _getpagesize($size)
	{
		if(is_string($size))
		{
			$size = strtolower($size);
			if(!isset($this->StdPageSizes[$size]))
				$this->Error('Unknown page size: '.$size);
			$a = $this->StdPageSizes[$size];
			return [$a[0]/$this->k, $a[1]/$this->k];
		}
		else
		{
			if($size[0]>$size[1])
				return [$size[1], $size[0]];
			else
				return $size;
		}
	}

	protected function _beginpage($orientation, $size, $rotation)
	{
		$this->page++;
		$this->pages[$this->page] = '';
		$this->state = 2;
		$this->x = $this->lMargin;
		$this->y = $this->tMargin;
		$this->FontFamily = '';
		if(!$orientation)
			$orientation = $this->DefOrientation;
		else
			$orientation = strtoupper($orientation[0]);
		if(!$size)
			$size = $this->DefPageSize;
		else
			$size = $this->_getpagesize($size);
		if($orientation!=$this->CurOrientation || $size[0]!=$this->CurPageSize[0] || $size[1]!=$this->CurPageSize[1])
		{
			if($orientation=='P')
			{
				$this->w = $size[0];
				$this->h = $size[1];
			}
			else
			{
				$this->w = $size[1];
				$this->h = $size[0];
			}
			$this->wPt = $this->w*$this->k;
			$this->hPt = $this->h*$this->k;
			$this->PageBreakTrigger = $this->h-$this->bMargin;
			$this->CurOrientation = $orientation;
			$this->CurPageSize = $size;
		}
		$this->CurRotation = $rotation;
	}

	protected function _endpage()
	{
		$this->state = 1;
	}

	protected function _escape($s)
	{
		return str_replace(['\\', ')', '(', "\r"], ['\\\\', '\\)', '\\(', ''], $s);
	}

	protected function _out($s)
	{
		if($this->state==2)
			$this->pages[$this->page] .= $s."\n";
		elseif($this->state==1)
			$this->_put($s);
		elseif($this->state==0)
			$this->Error('No page has been added yet');
		elseif($this->state==3)
			$this->Error('The document is closed');
	}

	protected function _put($s)
	{
		$this->buffer .= $s."\n";
	}

	protected function _getcorefont($family, $style)
	{
		$cw = array_fill(0, 256, 500);
		for($i=32;$i<=126;$i++) {
			$cw[chr($i)] = 600;
		}
		$cw[' '] = 250;
		$cw['i'] = 222; $cw['l'] = 222; $cw['j'] = 222; $cw['f'] = 278; $cw['t'] = 278; $cw['r'] = 333;
		$cw['m'] = 833; $cw['w'] = 667; $cw['M'] = 833; $cw['W'] = 944;
		
		$name = 'Helvetica';
		if($style=='B') $name = 'Helvetica-Bold';
		elseif($style=='I') $name = 'Helvetica-Oblique';
		elseif($style=='BI') $name = 'Helvetica-BoldOblique';
		
		return ['i'=>count($this->fonts)+1, 'type'=>'core', 'name'=>$name, 'up'=>-100, 'ut'=>50, 'cw'=>$cw];
	}

	protected function _enddoc()
	{
		$this->state = 1;
		$nb = $this->page;
		if(!empty($this->AliasNbPages))
		{
			for($n=1;$n<=$nb;$n++)
				$this->pages[$n] = str_replace($this->AliasNbPages,$nb,$this->pages[$n]);
		}
		
		// 1. Output Header
		$this->_putheader();
		
		// 2. Output Pages & Page Root Object 1
		$this->_putpages();
		
		// 3. Output Fonts, Images & Resources Object 2
		$this->_putresources();
		
		// 4. Output Document Info Object
		$this->_newobj();
		$infoObj = $this->n;
		$this->_put('<<');
		$this->_putinfo();
		$this->_put('>>');
		$this->_put('endobj');
		
		// 5. Output Document Catalog Object (Required by PDF specification)
		$this->_putcatalog();
		$catalogObj = $this->n;
		
		// 6. Output Cross-Reference Table (XREF)
		$xrefOffset = strlen($this->buffer);
		$this->_put('xref');
		$this->_put('0 '.($this->n+1));
		$this->_put('0000000000 65535 f ');
		for($i=1; $i<=$this->n; $i++)
		{
			$this->_put(sprintf('%010d 00000 n ', $this->offsets[$i]));
		}
		
		// 7. Output Trailer Dictionary
		$this->_put('trailer');
		$this->_put('<<');
		$this->_put('/Size '.($this->n+1));
		$this->_put('/Root '.$catalogObj.' 0 R');
		$this->_put('/Info '.$infoObj.' 0 R');
		$this->_put('>>');
		$this->_put('startxref');
		$this->_put($xrefOffset);
		$this->_put('%%EOF');
		$this->state = 3;
	}

	protected function _putheader()
	{
		$this->_put('%PDF-'.$this->PDFVersion);
		$this->_put("%\xE2\xE3\xCF\xD3");
	}

	protected function _putpages()
	{
		$nb = $this->page;
		for($n=1;$n<=$nb;$n++)
		{
			$this->_newobj();
			$this->_put('<</Type /Page');
			$this->_put('/Parent 1 0 R');
			$this->_put(sprintf('/MediaBox [0 0 %.2F %.2F]',$this->wPt,$this->hPt));
			$this->_put('/Resources 2 0 R');
			$this->_put('/Contents '.($this->n+1).' 0 R>>');
			$this->_put('endobj');
			
			// Page content
			$p = ($this->compress) ? gzcompress($this->pages[$n]) : $this->pages[$n];
			$this->_newobj();
			$this->_put('<<'.($this->compress ? '/Filter /FlateDecode ' : '').'/Length '.strlen($p).'>>');
			$this->_putstream($p);
			$this->_put('endobj');
		}
		// Pages root (Object 1)
		$this->offsets[1] = strlen($this->buffer);
		$this->_put('1 0 obj');
		$this->_put('<</Type /Pages');
		$kids = '/Kids [';
		for($n=1;$n<=$nb;$n++)
			$kids .= (3+2*($n-1)).' 0 R ';
		$this->_put($kids.']');
		$this->_put('/Count '.$nb);
		$this->_put('>>');
		$this->_put('endobj');
	}

	protected function _putresources()
	{
		$this->_putfonts();
		$this->_putimages();
		
		// Resources dictionary (Object 2)
		$this->offsets[2] = strlen($this->buffer);
		$this->_put('2 0 obj');
		$this->_put('<<');
		$this->_put('/ProcSet [/PDF /Text /ImageB /ImageC /ImageI]');
		$this->_put('/Font <<');
		foreach($this->fonts as $font)
			$this->_put('/F'.$font['i'].' '.$font['n'].' 0 R');
		$this->_put('>>');
		if(!empty($this->images))
		{
			$this->_put('/XObject <<');
			foreach($this->images as $image)
				$this->_put('/I'.$image['i'].' '.$image['n'].' 0 R');
			$this->_put('>>');
		}
		$this->_put('>>');
		$this->_put('endobj');
	}

	protected function _putfonts()
	{
		foreach($this->fonts as $k=>$font)
		{
			$this->_newobj();
			$this->fonts[$k]['n'] = $this->n;
			$this->_put('<</Type /Font');
			$this->_put('/BaseFont /'.$font['name']);
			$this->_put('/Subtype /Type1');
			$this->_put('/Encoding /WinAnsiEncoding');
			$this->_put('>>');
			$this->_put('endobj');
		}
	}

	protected function _putimages()
	{
		foreach($this->images as $file=>$info)
		{
			$smaskObj = 0;
			// If image has an Alpha transparency mask, emit the SMask image object first
			if(!empty($info['has_smask']) && !empty($info['smask_data']))
			{
				$this->_newobj();
				$smaskObj = $this->n;
				$this->_put('<</Type /XObject');
				$this->_put('/Subtype /Image');
				$this->_put('/Width '.$info['w']);
				$this->_put('/Height '.$info['h']);
				$this->_put('/ColorSpace /DeviceGray');
				$this->_put('/BitsPerComponent 8');
				$this->_put('/Filter /FlateDecode');
				$this->_put('/Length '.strlen($info['smask_data']).'>>');
				$this->_putstream($info['smask_data']);
				$this->_put('endobj');
			}
			
			// Main Image XObject
			$this->_newobj();
			$this->images[$file]['n'] = $this->n;
			$this->_put('<</Type /XObject');
			$this->_put('/Subtype /Image');
			$this->_put('/Width '.$info['w']);
			$this->_put('/Height '.$info['h']);
			$this->_put('/ColorSpace /'.$info['cs']);
			$this->_put('/BitsPerComponent '.$info['bpc']);
			$this->_put('/Filter /'.$info['f']);
			if($smaskObj > 0)
			{
				$this->_put('/SMask '.$smaskObj.' 0 R');
			}
			$this->_put('/Length '.strlen($info['data']).'>>');
			$this->_putstream($info['data']);
			$this->_put('endobj');
		}
	}

	protected function _putcatalog()
	{
		$this->_newobj();
		$this->_put('<</Type /Catalog');
		$this->_put('/Pages 1 0 R');
		if($this->ZoomMode=='fullpage')
			$this->_put('/OpenAction [3 0 R /Fit]');
		elseif($this->ZoomMode=='fullwidth')
			$this->_put('/OpenAction [3 0 R /FitH null]');
		elseif($this->ZoomMode=='real')
			$this->_put('/OpenAction [3 0 R /Fit [0 0 1]]');
		elseif(!is_string($this->ZoomMode))
			$this->_put('/OpenAction [3 0 R /XYZ null null '.sprintf('%.2F',$this->ZoomMode/100).']');
		if($this->LayoutMode=='single')
			$this->_put('/PageLayout /SinglePage');
		elseif($this->LayoutMode=='continuous')
			$this->_put('/PageLayout /OneColumn');
		elseif($this->LayoutMode=='two')
			$this->_put('/PageLayout /TwoColumnLeft');
		$this->_put('>>');
		$this->_put('endobj');
	}

	protected function _putinfo()
	{
		$this->_put('/Producer '.$this->_textstring('Lenstax Recovery Engine (FPDF 1.86 Standards-Compliant)'));
		$this->_put('/CreationDate '.$this->_textstring('D:'.date('YmdHis')));
		if(isset($this->metadata['Title']))
			$this->_put('/Title '.$this->_textstring($this->metadata['Title']));
		if(isset($this->metadata['Subject']))
			$this->_put('/Subject '.$this->_textstring($this->metadata['Subject']));
		if(isset($this->metadata['Author']))
			$this->_put('/Author '.$this->_textstring($this->metadata['Author']));
		if(isset($this->metadata['Keywords']))
			$this->_put('/Keywords '.$this->_textstring($this->metadata['Keywords']));
		if(isset($this->metadata['Creator']))
			$this->_put('/Creator '.$this->_textstring($this->metadata['Creator']));
	}

	protected function _newobj()
	{
		$this->n++;
		$this->offsets[$this->n] = strlen($this->buffer);
		$this->_put($this->n.' 0 obj');
	}

	protected function _putstream($data)
	{
		$this->_put('stream');
		$this->_put($data);
		$this->_put('endstream');
	}

	protected function _textstring($s)
	{
		return '('.$this->_escape($s).')';
	}

	protected function _dounderline($x, $y, $txt)
	{
		$up = $this->CurrentFont['up'];
		$ut = $this->CurrentFont['ut'];
		$w = $this->GetStringWidth($txt)+$this->ws*substr_count($txt,' ');
		return sprintf('%.2F %.2F %.2F %.2F re f',$x*$this->k,($this->h-($y-$up/1000*$this->FontSize))*$this->k,$w*$this->k,-$ut/1000*$this->FontSizePt);
	}

	protected function _httpencode($param, $value, $isUTF8)
	{
		return $param.'="'.$value.'"';
	}
}
