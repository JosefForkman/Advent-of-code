import fs from "fs";

const input = fs.readFileSync("input.txt", "utf-8");

const parsed = input.split("\n").map((line) => line.trim()).filter((line) => line !== "").map((line) => parseInt(line, 10));

const groped = Object.groupBy(parsed, (value) => value);

const sorted = Object.entries(groped).sort((a, b) => b[1].length - a[1].length);

const topThree = sorted.slice(0, 3);

let sum = parseInt(topThree[0][0]);
for (let i = 1; i < topThree.length; i++) {
    const [value, occurrences] = topThree[i];

    sum *= parseInt(value);
}

console.log(topThree);
console.log(sum);
