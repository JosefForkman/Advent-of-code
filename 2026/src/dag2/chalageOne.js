import { readFileSync } from "fs";

const input = readFileSync("exampel.txt", "utf-8");
const program = "vvvvvv";

// let previousIndex = input.indexOf("r");

// console.log({previousIndex});


// const distances = [];

// program.split("").forEach((char) => {
//   const currentIndex = input.indexOf(char, previousIndex + 1);

//   distances.push(currentIndex - previousIndex);
//   previousIndex = currentIndex;

//   console.log(currentIndex);


// //   console.log(input);
// //   console.log(previousIndex);
// });


// const totalDistance = distances.reduce((distanceSum, currentDistance) => distanceSum + currentDistance, 0);
// console.log({totalDistance, distances});


// /*
//    roygbvroygbvroygbvroygbvroygbvroygbvroygbvroygbv
//          ^^^^^^
//    r = 7 
//    o = 1
//    y = 1
//    g = 1
//    b = 1
//    v = 1
// */


function followProgramOnWaypoints(waypoints, program = "obbvb", startFromFirstRed = true) {
  const track = waypoints.trim();
  const commands = program.trim();

  if (!track || !commands) return 0;

  let pos = startFromFirstRed ? track.indexOf("r") : 0;
  if (pos === -1) {
    throw new Error("Ingen röd waypoint ('r') hittades i banan.");
  }

  let distance = 0;

  for (const cmd of commands) {
    const nextIndex = track.indexOf(cmd, pos + 1);
    if (nextIndex === -1) {
      throw new Error(
        `Ingen waypoint med färgen '${cmd}' hittades efter index ${pos}.`
      );
    }

    distance += nextIndex - pos;
    pos = nextIndex;
  }

  return distance;
}


console.log(followProgramOnWaypoints(input, program, true));
