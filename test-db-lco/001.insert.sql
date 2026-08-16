use lcov2;
alter table customers modify status varchar(20) default 'wait' after appointment_date;