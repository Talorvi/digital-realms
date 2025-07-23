<?php

namespace App\Models\Battles;

use App\Models\UserDigimon;
use App\Models\AttackTechnique;
use App\Models\UnlockedAttackTechnique;

class SingleBattle
{
    private UserDigimon $player1Digimon;
    private UserDigimon $player2Digimon;
    private int $player1DigimonHp;
    private int $player2DigimonHp;
    private bool $isPlayer1Turn;

    public function setPlayers(UserDigimon $player1Digimon, UserDigimon $player2Digimon): void
    {
        $this->player1Digimon = $player1Digimon;
        $this->player2Digimon = $player2Digimon;

        $player1Bonuses = $this->getLevelBasedIncreases($player1Digimon);
        $player2Bonuses = $this->getLevelBasedIncreases($player2Digimon);

        $this->player1DigimonHp = $this->calculateInitialHp($player1Digimon->digimon->stage) + $player1Bonuses['hpBonus'];
        $this->player2DigimonHp = $this->calculateInitialHp($player2Digimon->digimon->stage) + $player2Bonuses['hpBonus'];

        $this->isPlayer1Turn = true;
    }

    public function start(): array
    {
        $events = [];
        while (!$this->isBattleOver()) {
            $event = $this->executeTurn();
            $events[] = $event;
            $this->switchTurns();
        }
        return $events;
    }

    protected function executeTurn(): array
    {
        $attacker = $this->getCurrentAttacker();
        $defender = $this->getCurrentDefender();

        $techniques = $attacker->digimon->attackTechniques()
            ->wherePivot('required_level', '<=', $attacker->getLevel())
            ->get()
            ->filter(fn (AttackTechnique $t) => $t->energy_cost <= $attacker->energy);

        if ($techniques->isEmpty()) {
            $technique = new AttackTechnique([
                'name' => 'Basic Attack',
                'power' => 0,
                'accuracy' => 75,
                'energy_cost' => 0,
                'type' => 'normal',
            ]);
        } else {
            $technique = $techniques->random();
        }

        $attacker->energy -= $technique->energy_cost;
        if ($attacker->energy < 0) {
            $attacker->energy = 0;
        }

        $hitProbability = $technique->accuracy / 100;

        if (mt_rand() / mt_getrandmax() < $hitProbability) {
            $damage = $this->calculateTechniqueDamage($attacker, $technique);

            if ($defender === $this->player1Digimon) {
                $this->player1DigimonHp -= $damage;
            } else {
                $this->player2DigimonHp -= $damage;
            }

            $event = [
                'type' => 'attack',
                'attacker' => $attacker->id,
                'defender' => $defender->id,
                'technique' => $technique->name,
                'damage' => $damage,
                'energy_remaining' => $attacker->energy,
            ];
        } else {
            $event = [
                'type' => 'miss',
                'attacker' => $attacker->id,
                'defender' => $defender->id,
                'technique' => $technique->name,
                'energy_remaining' => $attacker->energy,
            ];
        }

        if ($technique->id) {
            UnlockedAttackTechnique::firstOrCreate([
                'user_id' => $attacker->user_id,
                'attack_technique_id' => $technique->id,
            ]);
        }

        return $event;
    }

    protected function getCurrentAttacker(): UserDigimon
    {
        return $this->isPlayer1Turn ? $this->player1Digimon : $this->player2Digimon;
    }

    protected function getCurrentDefender(): UserDigimon
    {
        return $this->isPlayer1Turn ? $this->player2Digimon : $this->player1Digimon;
    }

    protected function switchTurns(): void
    {
        $this->isPlayer1Turn = !$this->isPlayer1Turn;
    }

    protected function calculateTechniqueDamage(UserDigimon $attacker, AttackTechnique $technique): int
    {
        $basePower = $attacker->getPower() + $technique->power;

        $levelFactor = 1 + ($attacker->getLevel() / 10);
        $trainingFactor = 1 + ($attacker->getTraining() / 50);

        $damage = $basePower * $levelFactor * $trainingFactor;

        $randomFactor = mt_rand(90, 110) / 100;

        return max(1, (int) round($damage * $randomFactor));
    }

    private function isBattleOver(): bool
    {
        return $this->player1DigimonHp <= 0 || $this->player2DigimonHp <= 0;
    }

    public function getWinner(): ?UserDigimon
    {
        if ($this->isBattleOver()) {
            return $this->player1DigimonHp <= 0 ? $this->player2Digimon : $this->player1Digimon;
        }
        return null;
    }

    public function getLoser(): ?UserDigimon
    {
        if ($this->isBattleOver()) {
            return $this->player1DigimonHp <= 0 ? $this->player1Digimon : $this->player2Digimon;
        }
        return null;
    }

    private function calculateInitialHp(int $stage): int
    {
        return match ($stage) {
            1 => 1,
            2 => 5,
            3 => 10,
            4 => 12,
            5 => 14,
            6 => 16,
            default => 10,
        };
    }

    public function getLevelBasedIncreases(UserDigimon $userDigimon): array
    {
        $levelBonuses = [
            2 => ['hp' => 2, 'power' => 0],
            3 => ['hp' => 0, 'power' => 10],
            5 => ['hp' => 2, 'power' => 0],
            6 => ['hp' => 2, 'power' => 10],
            8 => ['hp' => 2, 'power' => 0],
            9 => ['hp' => 0, 'power' => 10],
            10 => ['hp' => 2, 'power' => 0],
        ];

        $hpBonus = 0;
        $powerBonus = 0;

        foreach ($levelBonuses as $levelThreshold => $bonus) {
            if ($userDigimon->getLevel() >= $levelThreshold) {
                $hpBonus += $bonus['hp'];
                $powerBonus += $bonus['power'];
            } else {
                break;
            }
        }

        return [
            'hpBonus' => $hpBonus,
            'powerBonus' => $powerBonus,
        ];
    }
}
