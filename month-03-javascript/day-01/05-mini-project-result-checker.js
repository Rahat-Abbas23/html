// Day 1 mini project, result checker
const student = { name: 'Fatima', className: 'Class 9', marks: 92 };
function grade(marks) {
  if (marks >= 80) return 'A';
  if (marks >= 60) return 'B';
  if (marks >= 40) return 'C';
  return 'Fail';
}
const status = student.marks >= 40 ? 'Passed' : 'Failed';
console.log(`${student.name}, ${student.className}, marks ${student.marks}, grade ${grade(student.marks)}, ${status}`);
