<?php

function fahrenheitToCelsius ($f) {
	$c = ($f - 32) * 5/9;
	
	return $c;

}

$degToConvert = 68;
echo $degToConvert . '&deg;F = ' . fahrenheitToCelsius($degToConvert) . '&degC';

echo '<br>';

// The above works, the below solution is the same as above but it uses arrow function to make it one line, shorter

$fahrenheitToCelsius = fn($f) => ($f - 32) * 5/9;
	
$degToConvert = 68;
echo $degToConvert . '&deg;F = ' . $fahrenheitToCelsius($degToConvert) . '&degC';

echo '<br>';

// Harder solution, using closure

$baseTemp = 32;

$fahrenheitToCelsius = function ($f) use ($baseTemp) {

 return ($f - $baseTemp) * 5/9;
};
	

$degToConvert = 68;
echo $degToConvert . '&deg;F = ' . $fahrenheitToCelsius($degToConvert) . '&degC';

echo '<br>';

// The next challenge is simpler
// pass array of names and have them uppercase

function printNamesToUpperCase($names)
{
	foreach($names as $name) {
		$uppercaseName = strtoupper($name);
		echo $uppercaseName . '<br>';	
		
	}

}

$names = ['Alice', 'Bob', 'Steve', 'Margret'];
	printNamesToUpperCase($names);
	
	echo '<br>';
	

// The next challenge find the longest word
// 1. Create a function called findLongestword that takes a sentence as an argument.
// 2. The function should return the longest word in the sentence.
// 3. The output should look like this:

function findLongestword($sentence) {
	$words = explode(' ', $sentence);
	
	$longestWord = '';
	
	foreach($words as $word) {
	    $word = trim($word);
	    
	    if(strlen($word) > strlen($longestWord) || $longestWord === '') {
	    $longestWord = $word;	
	   }	
	}
	
	return $longestWord;

}


echo findLongestword('The quick brown fox jumped over the lazy dog');

// The output should be jumped because jumped is the longest.


?>