<?php

class pluginTarosTarotDailyCard extends Plugin {

	private static $deckCache = null;

	public function init()
	{
		$this->dbFields = array(
			'label' => 'Daily Tarot Card',
			'theme' => 'dark',
			'allowReversed' => true,
			'allowShuffle' => true
		);
	}

	private function loadDeck()
	{
		if (self::$deckCache !== null) {
			return self::$deckCache;
		}
		$path = __DIR__ . DS . 'data' . DS . 'cards.json';
		if (!is_file($path) || !is_readable($path)) {
			self::$deckCache = array();
			return self::$deckCache;
		}
		$raw = file_get_contents($path);
		$decoded = is_string($raw) ? json_decode($raw, true) : null;
		self::$deckCache = is_array($decoded) ? $decoded : array();
		return self::$deckCache;
	}

	private function getDailyCard($allowReversed)
	{
		$deck = $this->loadDeck();
		$count = count($deck);
		if ($count === 0) {
			return null;
		}
		$utcDate = gmdate('Y-m-d');
		$hash = (int)sprintf('%u', crc32('taros-tarot-' . $utcDate));
		$card = $deck[$hash % $count];
		$isReversed = $allowReversed && (($hash >> 8) % 3 === 0);
		return array(
			'card' => $card,
			'orientation' => $isReversed ? 'reversed' : 'upright',
			'date' => $utcDate
		);
	}

	public function form()
	{
		$label = htmlspecialchars((string)$this->getValue('label'), ENT_QUOTES, 'UTF-8');
		$theme = (string)$this->getValue('theme');
		$allowReversed = (bool)$this->getValue('allowReversed');
		$allowShuffle = (bool)$this->getValue('allowShuffle');

		$html  = '<div class="alert alert-primary" role="alert">';
		$html .= 'Bundles all 78 Rider-Waite-Smith tarot cards locally. Runs 100% offline with zero external requests or tracking.';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>Widget Title</label>';
		$html .= '<input id="jslabel" name="label" type="text" value="' . $label . '">';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>Theme</label>';
		$html .= '<select name="theme">';
		$html .= '<option value="dark"' . ($theme === 'dark' ? ' selected' : '') . '>Midnight Indigo (Dark)</option>';
		$html .= '<option value="light"' . ($theme === 'light' ? ' selected' : '') . '>Warm Parchment (Light)</option>';
		$html .= '</select>';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>Allow Reversed Cards</label>';
		$html .= '<select name="allowReversed">';
		$html .= '<option value="true"' . ($allowReversed ? ' selected' : '') . '>Enabled</option>';
		$html .= '<option value="false"' . (!$allowReversed ? ' selected' : '') . '>Upright Only</option>';
		$html .= '</select>';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>Show "Draw Again" Shuffle Button</label>';
		$html .= '<select name="allowShuffle">';
		$html .= '<option value="true"' . ($allowShuffle ? ' selected' : '') . '>Enabled</option>';
		$html .= '<option value="false"' . (!$allowShuffle ? ' selected' : '') . '>Daily Card Only</option>';
		$html .= '</select>';
		$html .= '</div>';

		return $html;
	}

	public function siteHead()
	{
		return '<style>'
			. '.ttbl-box{border-radius:10px;padding:14px;font-family:system-ui,-apple-system,sans-serif;line-height:1.45}'
			. '.ttbl-dark{background:#131629;color:#f3f0e8;border:1px solid rgba(212,175,55,.35)}'
			. '.ttbl-light{background:#fbf7ec;color:#1e2235;border:1px solid rgba(140,107,16,.3)}'
			. '.ttbl-meta{display:flex;justify-content:space-between;font-size:.75rem;text-transform:uppercase;letter-spacing:.04em;opacity:.78;margin-bottom:6px}'
			. '.ttbl-name{margin:0 0 6px;font-size:1.05rem;font-weight:700}'
			. '.ttbl-kw{margin:0 0 8px;font-size:.82rem;font-weight:600;opacity:.85}'
			. '.ttbl-meaning{margin:0;font-size:.88rem}'
			. '.ttbl-btn{margin-top:10px;border:1px solid #d4af37;background:#d4af37;color:#131629;border-radius:6px;padding:5px 10px;font-size:.8rem;font-weight:600;cursor:pointer}'
			. '</style>';
	}

	public function siteSidebar()
	{
		$allowReversed = (bool)$this->getValue('allowReversed');
		$allowShuffle = (bool)$this->getValue('allowShuffle');
		$theme = (string)$this->getValue('theme') === 'light' ? 'ttbl-light' : 'ttbl-dark';
		$draw = $this->getDailyCard($allowReversed);
		if ($draw === null) {
			return '';
		}

		$card = $draw['card'];
		$orient = $draw['orientation'];
		$kwList = $orient === 'reversed' ? $card['reversedKeywords'] : $card['uprightKeywords'];
		$meaning = $orient === 'reversed' ? $card['reversed'] : $card['upright'];
		$arcana = ucfirst((string)$card['arcana']) . ' Arcana' . (!empty($card['suit']) ? ' · ' . ucfirst((string)$card['suit']) : '');

		$esc = function ($val) {
			return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
		};

		$html  = '<div class="plugin plugin-taros-tarot-daily-card">';
		$html .= '<h2 class="plugin-label">' . $esc($this->getValue('label')) . '</h2>';
		$html .= '<div class="plugin-content">';
		$html .= '<div class="ttbl-box ' . $theme . '" data-ttbl-widget="1" data-reversed="' . ($allowReversed ? 'true' : 'false') . '">';
		$html .= '<div class="ttbl-meta"><span data-ttbl-arc>' . $esc($arcana) . '</span><span data-ttbl-orient>' . $esc(ucfirst($orient)) . '</span></div>';
		$html .= '<h3 class="ttbl-name" data-ttbl-name>' . $esc($card['name']) . '</h3>';
		$html .= '<p class="ttbl-kw" data-ttbl-kw>' . $esc(implode(' · ', $kwList)) . '</p>';
		$html .= '<p class="ttbl-meaning" data-ttbl-meaning>' . $esc($meaning) . '</p>';

		if ($allowShuffle) {
			$deckJson = json_encode($this->loadDeck(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
			$html .= '<button type="button" class="ttbl-btn" data-ttbl-shuffle>Draw Another Card</button>';
			$html .= '<script type="application/json" data-ttbl-deck>' . $deckJson . '</script>';
			$html .= '<script>(function(){var w=document.querySelector("[data-ttbl-widget]");if(!w||w.dataset.bound)return;w.dataset.bound="1";var d=[];try{d=JSON.parse(w.querySelector("[data-ttbl-deck]").textContent||"[]")}catch(e){return}var b=w.querySelector("[data-ttbl-shuffle]");if(!b||!d.length)return;var rev=w.getAttribute("data-reversed")==="true";b.addEventListener("click",function(){var c=d[Math.floor(Math.random()*d.length)];var o=(rev&&Math.random()<0.33)?"reversed":"upright";var arc=(c.arcana==="major"?"Major Arcana":"Minor Arcana")+(c.suit?" · "+c.suit.charAt(0).toUpperCase()+c.suit.slice(1):"");w.querySelector("[data-ttbl-arc]").textContent=arc;w.querySelector("[data-ttbl-orient]").textContent=o.charAt(0).toUpperCase()+o.slice(1);w.querySelector("[data-ttbl-name]").textContent=c.name;w.querySelector("[data-ttbl-kw]").textContent=((o==="reversed"?c.reversedKeywords:c.uprightKeywords)||[]).join(" · ");w.querySelector("[data-ttbl-meaning]").textContent=o==="reversed"?c.reversed:c.upright;});})();</script>';
		}

		$html .= '</div></div></div>';
		return $html;
	}
}
