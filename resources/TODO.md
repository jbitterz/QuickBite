# TODO: Ensure Restaurant Users are Stored in Restaurants Table

## Steps to Complete

- [ ] Update migration file to change 'owner_id' to unsignedBigInteger and add foreign key constraint
- [ ] Modify AuthController to use 'owner_id' instead of 'user_id' and add image upload handling for restaurants
- [ ] Add image input field to register.blade.php for restaurant role
- [ ] Run the updated migration to apply database changes
- [ ] Test the registration form for restaurants with image upload functionality

## Files to Edit
- database/migrations/2025_12_01_162755_create_restaurants_table.php
- app/Http/Controllers/AuthController.php
- resources/views/auth/register.blade.php
