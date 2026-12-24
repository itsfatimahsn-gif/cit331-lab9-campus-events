
# Lab 9 notes

## Task 1: arrays

1. What does unset() leave behind in the keys of an indexed array?

   unset() removes the selected element but does not automatically renumber the remaining keys. array_values() creates a new sequentially indexed array.

2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list?

   Because array_filter preserves the original keys of matching elements. Use array_values() to reset the keys.

3. What is the PHP equivalent of JavaScript's map, filter and reduce?

   PHP uses array_map(), array_filter(), and array_reduce().

4. What does usort need as its second argument, and what does <=> return?

   usort() needs a comparison function. The spaceship operator returns -1, 0, or 1 depending on whether the left value is smaller, equal, or greater than the right value.

5. Why is an array of records the same shape as JSON?

   Both can represent a list of objects or records, where each record contains named fields and values.
