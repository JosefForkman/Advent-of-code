import fs from "fs";

const input = fs.readFileSync("input.txt", "utf-8");

const parsedInput = input
    .split("\n")
    .map((line) => line.trim())
    .filter((line) => line !== "")
    .map((line) => parseInt(line, 10));

const groped = Object.groupBy(parsedInput, (value) => value);

const sorted = Object.entries(groped).sort((a, b) => b[1].length - a[1].length);

const lastThree = sorted.slice(-3);

let sum = parseInt(lastThree[0][0]);
for (let i = 1; i < lastThree.length; i++) {
    const [value] = lastThree[i];

    sum *= parseInt(value);
}

console.log(lastThree);
console.log(sum);
