<?php

namespace K2\Search;

use K2\System\Tools;

class Search
{
    public string $value = '';

    const REVERE = '/^((?:пере|обез|обес|недо|пред|противо)*.*?[аеиоуыэюя])(.*)$/u';
    const PERFECT_GERUND = '/(ив|ивши|ившись|ыв|ывши|ывшись|вшись|авший|авшое|авшись|явшись|авши|явши)$/u';
    const REFLEXIVE = '/(ь?с[яь])$/u';
    const ADJECTIVE = '/(ее|ие|ые|ое|ими|ыми|ей|ий|ый|ой|ем|им|ым|ом|его|ого|ему|ому|их|ых|ую|юю|ая|яя|ою|ею)$/u';
    const PARTICIPLE = '/((ивш|ывш|ущ|ющ|ующ)|((?<=[ая])(ем|нн|вш|ущ|ющ|щ)))$/u';
    const VERB = '/(ала|али|ат|ать|ают|еем|еет|еете|еешь|ей|ейте|ели|ело|ем|ен|ена|ено|ены|ет|ете|еть|еут|еуют|ешь|еют|ийте|ил|ила|или|ило|им|ит|ите|ить|ишь|йте|ла|ли|ло|на|нно|но|ны|ует|уй|уйте|ут|уть|ую|уют|ыл|ыла|ыли|ыло|ым|ыт|ыть|ьем|ю|ют|яла|ят|ять)$/u';
    const NOUN = '/(?<=.{1})(а|ев|ов|ие|ье|е|иями|ями|ами|еи|ии|и|ией|ей|ой|ий|й|иям|ям|ием|ем|ам|ом|о|у|ах|иях|ях|ы|ь|ию|ью|ю|ия|ья|я)$/u';
    const DERIVATION = '/[^аеиоуыэюя][аеиоуыэюя]+[^аеиоуыэюя]+[аеиоуыэюя].*(?<=о)сть?$/u';
    const ADVERB_SUFFIX = '/(жды|то|либо|нибудь|учи|ючи)$/u';
    const NOUN_SUFFIX = '/(?<=.{1})(ыг|чук|тор|тух|тел|тя|ств|ор|ер|ила|еныш|оня|онок|енок|онер|ь|онал|омец|овщик|евщик|овик|евик|овец|анист|нец|елец|алец|ан|ак|итянин|итор|ител|етик|енник|еник|енец|енек|ельщик|елин|аче|атик|ата|ат|анец|янец|анек|альщик|ал|аик|авк|явк|авец|овн|ович|евич|ичн|ич|ех|ышн|мейстер|ариус|уг|юг|уган|ук|юк|ул|ун|юн|ур|юр|ург|урк|ус|юс|ут|ют|утк|ютк|ух|юх|юш|уш|атор|ар|яр|яг|аг|льниц|лк|лиц|ис|ичк|ин|ын|ильщиц|ильщик|есс|ениц|ачк|ячк|анк|янк|арк|ярк|енц|изац|икац|антк|ент|янт|ант|истк|етк|атк|ир|ан|ян|анин|янин|ач|ен|ет|еств|ест|ец|изм|изн|ик|ник|ист|аист|тел|их|иц|ниц|овк|овщиц|евщиц|отк|льник|льщик|льщиц|ун|чик|щиц|чиц|щик|еньк|оньк|енк|онк|аш|яш|евт|ашк|ищ|инк|очк|ушк|юшк|ышк|ишк|очек|ечк|ушек|ышек|ыш|чонок|ок|чак|фоб)$/u';
    const ADJECTIVE_SUFFIX = '/(?<=.{1})(тор|тух|тель|тяй|онер|ь|ион|онал|нич|ийн|ышк|ишк|итянин|итор|итель|ир|ент|елин|евт|иче|ач|атель|тель|тел|атор|ярн|еств|арн|ионн|енц|изац|икац|абельн|арн|уозн|озн|ат|ичн|уальн|иальн|альн|ск|иров|ал|ель|ан|ян|аст|ев|ов|еват|оват|ен|енн|енск|лив|чив|ив|ин|овит|ит|шн|тельн|уч|чат|еньк|оньк|ехоньк|оханьк|ешеньк|ошеньк|ивн)$/u';
    const VERB_SUFFIX = '/(?<=.{1})(тя|ка|ева|ова|ыва|ива|нича|ну|ствова|ть|ти|ирова|ф)$/u';

    private function clear($pattern): int
    {
        $this->value = preg_replace($pattern, '', $this->value, -1, $count);

        return $count;
    }

    private function word($word): string
    {
        if (!preg_match($this::REVERE, $word, $match)) {
            return '';
        }

        $this->value = $match[2];
        $start = $match[1];

        if (!$this->clear($this::PERFECT_GERUND)) {
            $this->clear($this::REFLEXIVE);
            if ($this->clear($this::ADJECTIVE)) {
                while ($this->clear($this::ADJECTIVE_SUFFIX));
                $this->clear($this::PARTICIPLE);
            } else {
                if (!$this->clear($this::ADVERB_SUFFIX)) {
                    if ($this->clear($this::VERB)) {
                        while ($this->clear($this::VERB_SUFFIX));
                    } else {
                        $this->clear($this::NOUN);
                        while ($this->clear($this::NOUN_SUFFIX));
                    }
                }
            }
        }

        $this->clear('#и$#u');

        if (preg_match($this::DERIVATION, $this->value))
            $this->clear('#ость?$#u');

        if (!$this->clear('#ь$#u')) {
            $this->clear('#ейше?#u');
            $this->clear('#альн#u');
            $this->value = preg_replace('#нн$#u', 'н', $this->value);
        }

        $ret = $start . $this->value;
        $word = (mb_strlen($ret) < 3) ? mb_substr($word, 0, 3) : $ret;
        $this->value = '';
        return $word;
    }

    public function get($text): array
    {
        $text = mb_strtolower($text);
        $text = preg_replace("#[^a-zа-я0-9]+#u", ' ', $text);
        $text = preg_replace("#\s{2,}#", ' ', $text);
        $text = str_replace('ё', 'е', $text);

        $result = [];

        $list = array_unique(Tools::toArray($text, ' '));
        foreach ($list as $item) {
            $word = $this->word($item);
            if (strlen($word)) {
                $result[] = $word;
            } else {
                $result[] = $item;
            }
        }

        return $result;
    }

    public function getAsString($text): string
    {
        if ($list = $this->get($text)) {
            return '|' . implode('|', $list) . '|';
        }

        return '';
    }
}