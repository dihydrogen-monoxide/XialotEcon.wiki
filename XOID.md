XOID (<b>X</b>ialotEcon <b>O</b>bject <b>Id</b>entifier) is a 34-character-long string to uniquely identify every stored object in XialotEcon's database using the XialotEcon Data Model framework.

# Syntax
The syntax of a XOID is very simple:

```
[0-9a-f]{4}-[0-9a-f]{14}-[0-9a-f]{14}
```

The first 4 characters is created from the object type name. E.g. the type name of [[accounts|Account]] is `xialotecon.account`, and their XOIDs start with `b6e9`.

The next two groups of data are randomly generated at the time of object creation.

