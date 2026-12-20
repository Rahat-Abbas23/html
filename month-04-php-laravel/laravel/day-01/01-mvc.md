# Laravel Day 1, MVC

Laravel follows Model View Controller.

- Model talks to the database, for example a Student model.
- View is what the user sees, written in Blade.
- Controller receives the request, asks the model, sends data to the view.

Admin, Teacher, Student and Parent each get their own controllers and views, sharing the same models.
