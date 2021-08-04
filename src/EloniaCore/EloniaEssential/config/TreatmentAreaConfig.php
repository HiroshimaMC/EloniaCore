<?php

namespace EloniaCore\EloniaEssential\config;

class TreatmentAreaConfig{
	public const AREA_NAME = 'Treatment';

	public const RANKS_CAN_ACCESS = [
		'Knight',
		'Viking',
		'Expert',
		'Warrior',
		'King',
		'Lord',
		'Wizzard',
		'Legend'
	];

	/**
	 * in minute
	 */
	public const TIME_OF_TREATMENT = 10;

	public const START_ITEM = '468:0';

	public const FINAL_ITEM = '433:0';
}