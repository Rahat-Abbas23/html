// Day 1, conditions
function grade(marks) {
  if (marks >= 80) return 'A';
  else if (marks >= 60) return 'B';
  else if (marks >= 40) return 'C';
  else return 'Fail';
}
console.log(grade(85), grade(62), grade(45), grade(30));
const marks = 75;
console.log(marks >= 40 ? 'Passed' : 'Failed');
